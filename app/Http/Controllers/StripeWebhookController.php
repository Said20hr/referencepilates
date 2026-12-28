<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Notifications\AdminAlert;
use App\Notifications\MemberEmail;
use App\Support\SiteAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Http\Controllers\WebhookController as CashierWebhookController;
use Symfony\Component\HttpFoundation\Response;

class StripeWebhookController extends CashierWebhookController
{
    // ══════════════════════════════════════════════════════════════
    //  ENTRY POINT — override to add diagnostics
    //
    //  The parent handleWebhook() method:
    //    1. Verifies the Stripe-Signature header against STRIPE_WEBHOOK_SECRET
    //    2. Decodes the payload
    //    3. Calls handleEventType() which dispatches to your handleXxx() methods
    //
    //  If handleWebhook() returns 400 on every request, your STRIPE_WEBHOOK_SECRET
    //  is wrong. Run: stripe listen --print-secret and paste that value.
    // ══════════════════════════════════════════════════════════════

    public function handleWebhook(Request $request): Response
    {
        $eventType = $request->json('type', 'unknown');

        Log::info('[Webhook] ▶ Incoming Stripe event', [
            'type'       => $eventType,
            'has_sig'    => $request->hasHeader('Stripe-Signature'),
            'secret_set' => ! empty(config('cashier.webhook.secret')),
        ]);

        // Without the signing secret anyone could send a fake "payment received".
        if (empty(config('cashier.webhook.secret')) && ! app()->environment('local', 'testing')) {
            Log::critical('[Webhook] Refused: no webhook signing secret configured');
            SiteAlert::send('webhook-secret', 'Les messages de Stripe sont refusés : secret du webhook manquant', [
                'Le site ne reçoit plus les paiements, les échecs et les fins d\'abonnement.',
                'Renseignez le secret de signature du webhook dans Paramètres Stripe.',
            ]);

            return new Response('Webhook secret not configured', 403);
        }

        // Stripe can deliver the same event twice: never email twice.
        $seen = $request->json('id') ? 'stripe_event_'.$request->json('id') : null;
        if ($seen && Cache::has($seen)) {
            return $this->successMethod();
        }

        $response = parent::handleWebhook($request);

        if ($seen && $response->isSuccessful()) {
            Cache::put($seen, true, now()->addDays(4));
        }

        Log::info('[Webhook] ◀ Response sent', [
            'type'   => $eventType,
            'status' => $response->getStatusCode(),
        ]);

        return $response;
    }

    // ══════════════════════════════════════════════════════════════
    //  PAYMENTS
    // ══════════════════════════════════════════════════════════════

    /**
     * invoice.payment_succeeded
     */
    public function handleInvoicePaymentSucceeded(array $payload): Response
    {
        $invoice = $payload['data']['object'];

        Log::info('[Webhook] invoice.payment_succeeded received', [
            'invoice_id'  => $invoice['id'] ?? '—',
            'customer'    => $invoice['customer'] ?? '—',
            'amount_paid' => $invoice['amount_paid'] ?? 0,
        ]);

        // Skip $0 invoices (trial starts)
        if (($invoice['amount_paid'] ?? 0) === 0) {
            Log::info('[Webhook] Skipped $0 invoice (trial start)');
            return $this->successMethod();
        }

        $user = $this->getUserByCustomerId($invoice['customer'] ?? null);
        if (! $user) {
            return $this->successMethod();
        }

        // Idempotency — skip if already recorded
        $known = Payment::where('transaction_id', $invoice['id'])->first();
        if ($known && $known->status) {
            Log::info('[Webhook] Payment already recorded — skipping', [
                'transaction_id' => $invoice['id'],
            ]);
            return $this->successMethod();
        }

        $brand         = '—';
        $last4         = 0;
        $expMonth      = 0;
        $expYear       = 0;
        $receiptUrl    = null;
        $paymentMethod = $invoice['payment_intent'] ?? '—';

        try {
            $chargeId = $invoice['charge'] ?? null;
            if ($chargeId) {
                $stripe = new \Stripe\StripeClient(config('cashier.secret'));
                $charge = $stripe->charges->retrieve($chargeId, ['expand' => ['payment_method_details']]);
                $card   = $charge->payment_method_details->card ?? null;

                if ($card) {
                    $brand    = ucfirst($card->brand);
                    $last4    = (int) $card->last4;
                    $expMonth = (int) $card->exp_month;
                    $expYear  = (int) $card->exp_year;
                }

                $receiptUrl    = $charge->receipt_url ?? null;
                $paymentMethod = $charge->payment_method ?? $paymentMethod;
            }
        } catch (\Exception $e) {
            Log::warning('[Webhook] Could not fetch charge details: ' . $e->getMessage());
        }

        try {
            // The billing page may have saved this invoice while it was still unpaid.
            Payment::updateOrCreate(['transaction_id' => $invoice['id']], [
                'user_id'        => $user->id,
                'plan_id'        => $this->planIdForInvoice($invoice),
                'url_stripe'     => $receiptUrl,
                'brand'          => $brand,
                'last4'          => $last4,
                'exp_month'      => $expMonth,
                'exp_year'       => $expYear,
                'amount'         => round($invoice['amount_paid'] / 100, 2),
                'status'         => true,
                'payment_method' => $paymentMethod,
            ]);

            Log::info('[Webhook] ✅ Payment recorded', [
                'user_id'        => $user->id,
                'transaction_id' => $invoice['id'],
                'amount'         => $invoice['amount_paid'] / 100,
            ]);

            $this->sendReceipt($user, $invoice, $brand, $last4, $receiptUrl);
        } catch (\Exception $e) {
            Log::error('[Webhook] ❌ Failed to save payment: ' . $e->getMessage());
        }

        return $this->successMethod();
    }

    /**
     * invoice.payment_failed
     */
    public function handleInvoicePaymentFailed(array $payload): Response
    {
        $invoice = $payload['data']['object'];

        Log::warning('[Webhook] invoice.payment_failed received', [
            'invoice_id' => $invoice['id'] ?? '—',
            'customer'   => $invoice['customer'] ?? '—',
            'amount_due' => $invoice['amount_due'] ?? 0,
        ]);

        $user = $this->getUserByCustomerId($invoice['customer'] ?? null);
        if (! $user) {
            return $this->successMethod();
        }

        // Idempotency — one failed record per invoice
        if (Payment::where('transaction_id', 'like', $invoice['id'] . '_failed%')->exists()) {
            Log::info('[Webhook] Failed payment already recorded — skipping');
            return $this->successMethod();
        }

        try {
            Payment::create([
                'user_id'        => $user->id,
                'plan_id'        => $this->planIdForInvoice($invoice),
                // Fixed key — no time() suffix so the idempotency check above
                // reliably prevents duplicates even under concurrent retries.
                'transaction_id' => $invoice['id'] . '_failed',
                'url_stripe'     => null,
                'brand'          => '—',
                'last4'          => 0,
                'exp_month'      => 0,
                'exp_year'       => 0,
                'amount'         => round(($invoice['amount_due'] ?? 0) / 100, 2),
                'status'         => false,
                'payment_method' => '—',
            ]);

            Log::warning('[Webhook] ⚠️ Failed payment recorded', [
                'user_id' => $user->id,
                'amount'  => ($invoice['amount_due'] ?? 0) / 100,
            ]);
        } catch (\Exception $e) {
            Log::error('[Webhook] ❌ Failed to save failed payment: ' . $e->getMessage());
        }

        // First payment at checkout: the member sees the refusal on the page, and Stripe won't retry it.
        if (($invoice['billing_reason'] ?? null) === 'subscription_create') {
            return $this->successMethod();
        }

        $amount = $this->money(($invoice['amount_due'] ?? 0) / 100);
        $this->notifySafely(fn () => $user->notify(new MemberEmail(MemberEmail::PAYMENT_FAILED, ['amount' => $amount])));
        $this->notifySafely(fn () => AdminAlert::sendToAdmins(AdminAlert::PAYMENT_FAILED, $user, [
            'amount' => $amount,
            'lines'  => ['Stripe retentera le prélèvement automatiquement. Le membre a reçu un email pour mettre à jour sa carte.'],
        ]));

        return $this->successMethod();
    }

    // ══════════════════════════════════════════════════════════════
    //  SUBSCRIPTION LIFECYCLE
    // ══════════════════════════════════════════════════════════════

    /**
     * customer.subscription.created
     *
     * Cashier's parent creates or updates the local subscription row.
     * We add logging and a welcome email hook.
     */
    public function handleCustomerSubscriptionCreated(array $payload): Response
    {
        $data = $payload['data']['object'];

        Log::info('[Webhook] customer.subscription.created received', [
            'subscription_id' => $data['id']       ?? '—',
            'customer'        => $data['customer']  ?? '—',
            'status'          => $data['status']    ?? '—',
        ]);

        // Parent writes the subscription row to the DB.
        $response = parent::handleCustomerSubscriptionCreated($payload);

        $user = $this->getUserByCustomerId($data['customer'] ?? null);
        if (! $user) {
            return $response;
        }

        Log::info('[Webhook] ✅ Subscription CREATED — DB updated', [
            'user_id' => $user->id,
            'status'  => $data['status'] ?? '—',
            'trial'   => ($data['status'] ?? '') === 'trialing',
        ]);

        // Trials already send their own "trial started" emails at checkout.
        if (($data['status'] ?? '') === 'active') {
            $this->announcePaidStart($user);
        }

        return $response;
    }

    /**
     * customer.subscription.updated
     *
     * This is the most important event. It fires when:
     *   - trialing → active  (trial ended, first payment succeeded)
     *   - active → past_due  (payment failed)
     *   - past_due → active  (payment recovered)
     *   - any status → canceled  (manual cancel or Stripe gives up)
     *   - cancel_at_period_end toggled on/off
     *
     * Cashier's parent() updates stripe_status and ends_at in the DB.
     * We add specific logging and email hooks for each transition.
     */
    public function handleCustomerSubscriptionUpdated(array $payload): Response
    {
        $data = $payload['data']['object'];

        $newStatus      = $data['status']               ?? '—';
        $cancelAtEnd    = $data['cancel_at_period_end'] ?? false;
        $previousAttrs  = $payload['data']['previous_attributes'] ?? [];
        $previousStatus = $previousAttrs['status'] ?? null;

        Log::info('[Webhook] customer.subscription.updated received', [
            'subscription_id'      => $data['id']    ?? '—',
            'customer'             => $data['customer'] ?? '—',
            'previous_status'      => $previousStatus,
            'new_status'           => $newStatus,
            'cancel_at_period_end' => $cancelAtEnd,
        ]);

        // Parent updates stripe_status, ends_at, trial_ends_at in DB.
        // It answers nothing when a first payment expired and the row was removed.
        $response = parent::handleCustomerSubscriptionUpdated($payload) ?? $this->successMethod();

        $user = $this->getUserByCustomerId($data['customer'] ?? null);
        if (! $user) {
            return $response;
        }

        // Re-fetch the local subscription after the parent has written it.
        // This confirms the DB row actually changed.
        $localSub = $user->subscriptions()->where('stripe_id', $data['id'])->first();

        Log::info('[Webhook] ✅ Subscription UPDATED — DB state after parent()', [
            'user_id'         => $user->id,
            'local_status'    => $localSub?->stripe_status ?? 'row not found',
            'local_ends_at'   => $localSub?->ends_at,
            'local_trial_end' => $localSub?->trial_ends_at,
        ]);

        // ── Specific transition handling ──────────────────────────

        if ($previousStatus === 'trialing' && $newStatus === 'active') {
            Log::info('[Webhook] 🎉 Trial converted to active', ['user_id' => $user->id]);
            $this->notifySafely(fn () => $user->notify(new MemberEmail(MemberEmail::TRIAL_CONVERTED)));
            $this->notifySafely(fn () => AdminAlert::sendToAdmins(AdminAlert::NEW_PAID, $user, [
                'lines' => ['Fin de la période d\'essai : le membre est passé à l\'abonnement payant.'],
            ]));
        }

        // First payment confirmed after the bank's security check.
        if ($previousStatus === 'incomplete' && $newStatus === 'active') {
            $this->announcePaidStart($user);
        }

        if (in_array($previousStatus, ['past_due', 'unpaid'], true) && $newStatus === 'active') {
            Log::info('[Webhook] 💚 Payment recovered — subscription back to active', [
                'user_id' => $user->id,
            ]);
            $this->notifySafely(fn () => $user->notify(new MemberEmail(MemberEmail::PAYMENT_RECOVERED)));
        }

        if ($newStatus === 'past_due') {
            Log::warning('[Webhook] 🚨 Subscription past_due', ['user_id' => $user->id]);
            // The member already got the "payment failed" email from invoice.payment_failed.
        }

        if ($newStatus === 'unpaid') {
            Log::warning('[Webhook] 🔴 Subscription unpaid — all retries exhausted', [
                'user_id' => $user->id,
            ]);
            // Stripe gave up retrying; customer.subscription.deleted sends the "ended" email.
        }

        if ($cancelAtEnd && ! ($previousAttrs['cancel_at_period_end'] ?? false)) {
            Log::info('[Webhook] 📅 Scheduled to cancel at period end', [
                'user_id' => $user->id,
            ]);
            // Cancelling from the member area already sends the cancellation email.
        }

        if ($newStatus === 'paused') {
            Log::info('[Webhook] ⏸️ Subscription paused', ['user_id' => $user->id]);
        }

        return $response;
    }

    /**
     * customer.subscription.deleted
     *
     * Fired when a subscription is fully canceled — either by the user
     * (after the grace period ends) or by Stripe (after all retries fail).
     * Cashier's parent marks the local subscription as canceled.
     */
    public function handleCustomerSubscriptionDeleted(array $payload): Response
    {
        $data = $payload['data']['object'];

        Log::info('[Webhook] customer.subscription.deleted received', [
            'subscription_id' => $data['id']       ?? '—',
            'customer'        => $data['customer']  ?? '—',
            'status'          => $data['status']    ?? '—',
            'ended_at'        => $data['ended_at']  ?? '—',
        ]);

        // A first payment that never went through was not a subscription: nothing "ended".
        $neverStarted = in_array($data['status'] ?? null, ['incomplete', 'incomplete_expired'], true)
            || in_array($this->getUserByCustomerId($data['customer'] ?? null)?->subscriptions()
                ->where('stripe_id', $data['id'])->value('stripe_status'), ['incomplete', 'incomplete_expired'], true);

        // Parent marks the local subscription canceled.
        $response = parent::handleCustomerSubscriptionDeleted($payload);

        $user = $this->getUserByCustomerId($data['customer'] ?? null);
        if (! $user) {
            return $response;
        }

        $localSub = $user->subscriptions()->where('stripe_id', $data['id'])->first();

        Log::info('[Webhook] ✅ Subscription DELETED — DB state after parent()', [
            'user_id'      => $user->id,
            'local_status' => $localSub?->stripe_status ?? 'row not found',
            'local_ends_at'=> $localSub?->ends_at,
        ]);

        if ($neverStarted) {
            return $response;
        }

        $this->notifySafely(fn () => $user->notify(new MemberEmail(MemberEmail::SUBSCRIPTION_ENDED)));
        $this->notifySafely(fn () => AdminAlert::sendToAdmins(AdminAlert::SUBSCRIPTION_ENDED, $user));

        return $response;
    }

    /**
     * customer.subscription.trial_will_end
     *
     * Stripe sends this 3 days before a trial ends.
     * Use it to remind the user and prompt them to add a payment method
     * if they haven't already.
     */
    public function handleCustomerSubscriptionTrialWillEnd(array $payload): Response
    {
        $data = $payload['data']['object'];
        $user = $this->getUserByCustomerId($data['customer'] ?? null);

        $trialEnd = isset($data['trial_end'])
            ? \Carbon\Carbon::createFromTimestamp($data['trial_end'])->format('d/m/Y')
            : '—';

        Log::info('[Webhook] ⏳ Trial ending soon', [
            'user_id'   => $user?->id,
            'trial_end' => $trialEnd,
        ]);

        if (! $user) {
            return $this->successMethod();
        }

        // Already cancelled: "your subscription will start automatically" would be false.
        if (($data['cancel_at_period_end'] ?? false) || ! empty($data['cancel_at']) || ($data['status'] ?? null) === 'canceled') {
            return $this->successMethod();
        }

        $plan = Plan::first();
        $this->notifySafely(fn () => $user->notify(new MemberEmail(MemberEmail::TRIAL_ENDING, [
            'date'   => $trialEnd,
            'amount' => $plan ? $this->money($this->discounted((float) $plan->price, $data)) : null,
        ])));

        return $this->successMethod();
    }

    // ══════════════════════════════════════════════════════════════
    //  PAYMENT METHOD
    // ══════════════════════════════════════════════════════════════

    /**
     * payment_method.attached
     */
    public function handlePaymentMethodAttached(array $payload): Response
    {
        $data = $payload['data']['object'];
        $user = $this->getUserByCustomerId($data['customer'] ?? null);
        $card = $data['card'] ?? null;

        Log::info('[Webhook] 💳 Payment method attached', [
            'user_id' => $user?->id,
            'brand'   => $card['brand'] ?? '—',
            'last4'   => $card['last4'] ?? '—',
        ]);

        return $this->successMethod();
    }

    /**
     * payment_method.detached
     */
    public function handlePaymentMethodDetached(array $payload): Response
    {
        $data = $payload['data']['object'];
        $card = $data['card'] ?? null;

        Log::info('[Webhook] 🗑️ Payment method detached', [
            'brand' => $card['brand'] ?? '—',
            'last4' => $card['last4'] ?? '—',
        ]);

        return $this->successMethod();
    }

    // ══════════════════════════════════════════════════════════════
    //  PRIVATE HELPERS
    // ══════════════════════════════════════════════════════════════

    // ══════════════════════════════════════════════════════════════
    //  EMAILS
    // ══════════════════════════════════════════════════════════════

    /** An email that fails must never make Stripe retry the webhook. */
    private function notifySafely(callable $send): void
    {
        try {
            $send();
        } catch (\Throwable $e) {
            Log::error('[Webhook] Email not sent: '.$e->getMessage());
        }
    }

    /** A paid subscription that started without a trial: tell the member and the admins. */
    private function announcePaidStart(User $user): void
    {
        $this->notifySafely(fn () => $user->notify(new MemberEmail(MemberEmail::SUBSCRIPTION_STARTED)));
        $this->notifySafely(fn () => AdminAlert::sendToAdmins(AdminAlert::NEW_PAID, $user, [
            'lines' => ['Abonnement payant démarré directement, sans période d\'essai.'],
        ]));
    }

    /** The price after the subscription's promo code, when Stripe sends its details. */
    private function discounted(float $price, array $subscription): float
    {
        $coupon = $subscription['discount']['coupon'] ?? $subscription['discounts'][0]['coupon'] ?? null;

        if (! is_array($coupon)) {
            return $price;
        }

        return max(0, round(! empty($coupon['percent_off'])
            ? $price * (1 - $coupon['percent_off'] / 100)
            : $price - ($coupon['amount_off'] ?? 0) / 100, 2));
    }

    private function money(float $amount): string
    {
        return number_format($amount, 2, ',', ' ').' €';
    }

    private function sendReceipt(User $user, array $invoice, string $brand, int $last4, ?string $receiptUrl): void
    {
        $line   = $invoice['lines']['data'][0] ?? [];
        $nextAt = $line['period']['end'] ?? null;

        $this->notifySafely(fn () => $user->notify(new MemberEmail(MemberEmail::RECEIPT, [
            'amount'      => $this->money($invoice['amount_paid'] / 100),
            'date'        => now()->format('d/m/Y'),
            'card'        => $last4 ? trim($brand.' •••• '.str_pad((string) $last4, 4, '0', STR_PAD_LEFT)) : null,
            'next'        => $nextAt ? \Carbon\Carbon::createFromTimestamp($nextAt)->format('d/m/Y') : null,
            'receipt_url' => $receiptUrl,
        ])));

        // Last discounted invoice of a promo code: warn that the normal price comes back.
        $discountEnd = $invoice['discount']['end'] ?? ($invoice['discounts'][0]['end'] ?? null);
        if ($discountEnd && $nextAt && $discountEnd <= $nextAt) {
            $plan = Plan::first();
            $this->notifySafely(fn () => $user->notify(new MemberEmail(MemberEmail::PROMO_ENDING, [
                'date'   => \Carbon\Carbon::createFromTimestamp($nextAt)->format('d/m/Y'),
                'amount' => $plan ? $this->money((float) $plan->price) : null,
            ])));
        }
    }

    /** The plan whose Stripe price appears on the invoice (falls back to the first plan). */
    private function planIdForInvoice(array $invoice): ?int
    {
        $priceIds = collect($invoice['lines']['data'] ?? [])
            ->map(fn ($line) => $line['price']['id'] ?? $line['pricing']['price_details']['price'] ?? null)
            ->filter();

        return Plan::whereIn('stripe_id', $priceIds)->value('id') ?? Plan::first()?->id;
    }

    private function getUserByCustomerId(?string $customerId): ?User
    {
        if (! $customerId) {
            Log::warning('[Webhook] No customer ID in payload');
            return null;
        }

        $user = User::where('stripe_id', $customerId)->first();

        if (! $user) {
            Log::warning('[Webhook] No user found for Stripe customer', [
                'stripe_customer_id' => $customerId,
            ]);
        }

        return $user;
    }
}
