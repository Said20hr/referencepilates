<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Subscription;

class BillingController extends Controller
{
    // ── index ─────────────────────────────────────────────────────────

    public function index()
    {
        $user          = auth()->user();
        $subscriptions = Subscription::where('user_id', $user->id)->latest()->get();
        $plan          = Plan::first();

        // ── Sync Stripe invoices → local payments table ───────────
        $cacheKey = 'stripe_sync_' . $user->id;

        if (! Cache::has($cacheKey)) {
            $this->syncStripeInvoices($user, $plan);
            Cache::put($cacheKey, true, now()->addMinutes(5));
        }

        $payments = Payment::where('user_id', $user->id)->latest()->get();

        // ── Card details ──────────────────────────────────────────
        $paymentMethod = null;

        try {
            $pm = $user->defaultPaymentMethod();
            if ($pm && $pm->type === 'card') {
                $card   = $pm->card;
                $expiry = \Carbon\Carbon::createFromDate($card->exp_year, $card->exp_month, 1)->endOfMonth();

                $expired = $expiry->isPast();

                // ✅ Days REMAINING until expiry (not days elapsed)
                $daysUntilExpiry = now()->diffInDays($expiry, false); // false = signed (negative if past)
                $expiringSoon    = ! $expired && $daysUntilExpiry <= 30;

                $paymentMethod = [
                    'id'            => $pm->id,
                    'brand'         => ucfirst($card->brand),
                    'last4'         => $card->last4,
                    'exp_month'     => str_pad($card->exp_month, 2, '0', STR_PAD_LEFT),
                    'exp_year'      => $card->exp_year,
                    'expired'       => $expired,
                    'expiring_soon' => $expiringSoon,
                ];
            }
        } catch (\Exception $e) {
            Log::warning('[Billing] Could not fetch payment method: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);
        }

        // ── Setup intent for the card-update modal ────────────────
        $setupIntent = null;

        try {
            $setupIntent = $user->createSetupIntent();
        } catch (\Exception $e) {
            Log::warning('[Billing] Could not create setup intent: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);
        }

        return view('client.subscription', compact(
            'subscriptions',
            'plan',
            'payments',
            'paymentMethod',
            'setupIntent',
        ));
    }

    // ── update ────────────────────────────────────────────────────────

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'payment_method' => ['required', 'string', 'starts_with:pm_'],
        ]);

        $user = auth()->user();
        $plan = Plan::first();

        try {
            $user->addPaymentMethod($request->payment_method);
            $user->updateDefaultPaymentMethod($request->payment_method);

            Log::info('[Billing] Payment method updated', ['user_id' => $user->id]);

            if ($plan) {
                $subscription = $user->subscription($plan->stripe_name);

                if ($subscription && $subscription->stripe_status === 'past_due') {
                    $this->retryOutstandingInvoice($user, $subscription);
                }
            }

            Cache::forget('stripe_sync_' . $user->id);

            return redirect()->route('dashboard.billing.index')
                ->with('success', 'Votre moyen de paiement a été mis à jour avec succès.');

        } catch (\Stripe\Exception\CardException $e) {
            Log::error('[Billing] Card error updating payment method', [
                'user_id'      => $user->id,
                'stripe_code'  => $e->getStripeCode(),
                'decline_code' => $e->getDeclineCode(),
                'message'      => $e->getMessage(),
            ]);

            return redirect()->route('dashboard.billing.index')
                ->withErrors(['payment' => $e->getMessage()]);

        } catch (\Stripe\Exception\InvalidRequestException $e) {
            Log::error('[Billing] Stripe invalid request updating payment method', [
                'user_id' => $user->id,
                'param'   => $e->getStripeParam(),
                'message' => $e->getMessage(),
            ]);

            return redirect()->route('dashboard.billing.index')
                ->withErrors(['payment' => 'Requête invalide. Veuillez réessayer.']);

        } catch (\Exception $e) {
            Log::error('[Billing] Unexpected error updating payment method', [
                'user_id'   => $user->id,
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
            ]);

            return redirect()->route('dashboard.billing.index')
                ->withErrors([
                    'payment' => 'Impossible de mettre à jour votre moyen de paiement. Veuillez réessayer.',
                ]);
        }
    }

    // ─────────────────────────────────────────────────────────────────
    //  Private helpers
    // ─────────────────────────────────────────────────────────────────

    private function retryOutstandingInvoice($user, $subscription): void
    {
        try {
            $stripe = new \Stripe\StripeClient(config('cashier.secret'));

            $invoices = $stripe->invoices->all([
                'subscription' => $subscription->stripe_id,
                'status'       => 'open',
                'limit'        => 1,
            ]);

            if (empty($invoices->data)) {
                Log::info('[Billing] No open invoice found for past_due subscription retry', [
                    'user_id'         => $user->id,
                    'subscription_id' => $subscription->stripe_id,
                ]);
                return;
            }

            $stripe->invoices->pay($invoices->data[0]->id, [
                'payment_method' => $user->defaultPaymentMethod()?->id,
            ]);

            Log::info('[Billing] Outstanding invoice retried successfully', [
                'user_id'    => $user->id,
                'invoice_id' => $invoices->data[0]->id,
            ]);

        } catch (\Stripe\Exception\CardException $e) {
            Log::warning('[Billing] Retry invoice failed — card declined', [
                'user_id'      => $user->id,
                'stripe_code'  => $e->getStripeCode(),
                'decline_code' => $e->getDeclineCode(),
                'message'      => $e->getMessage(),
            ]);

        } catch (\Exception $e) {
            Log::warning('[Billing] Could not retry outstanding invoice', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function syncStripeInvoices($user, $plan): void
    {
        try {
            $invoices = $user->invoicesIncludingPending();

            foreach ($invoices as $invoice) {

                if ($invoice->rawTotal() <= 0) {
                    continue;
                }

                if (Payment::where('transaction_id', $invoice->id)->exists()) {
                    continue;
                }

                $brand         = '—';
                $last4         = 0;
                $expMonth      = 0;
                $expYear       = 0;
                $receiptUrl    = null;
                $paymentMethod = '—';

                try {
                    $stripeInvoice = $invoice->asStripeInvoice();
                    $chargeId      = $stripeInvoice->charge ?? null;

                    if ($chargeId) {
                        $stripe = new \Stripe\StripeClient(config('cashier.secret'));
                        $charge = $stripe->charges->retrieve($chargeId, [
                            'expand' => ['payment_method_details'],
                        ]);
                        $card = $charge->payment_method_details->card ?? null;

                        if ($card) {
                            $brand    = ucfirst($card->brand);
                            $last4    = (int) $card->last4;
                            $expMonth = (int) $card->exp_month;
                            $expYear  = (int) $card->exp_year;
                        }

                        $receiptUrl    = $charge->receipt_url ?? null;
                        $paymentMethod = $charge->payment_method ?? '—';
                    }
                } catch (\Exception $e) {
                    Log::warning('[Billing] Could not get charge details for invoice ' . $invoice->id . ': ' . $e->getMessage(), [
                        'user_id' => $user->id,
                    ]);
                }

                Payment::create([
                    'user_id'        => $user->id,
                    'plan_id'        => $plan?->id,
                    'type'           => 'subscription', // ✅ required field
                    'method'         => 'stripe',        // ✅ required field
                    'transaction_id' => $invoice->id,
                    'url_stripe'     => $receiptUrl,
                    'brand'          => $brand,
                    'last4'          => $last4,
                    'exp_month'      => $expMonth,
                    'exp_year'       => $expYear,
                    'amount'         => number_format($invoice->rawTotal() / 100, 2),
                    'status'         => $invoice->status === 'paid',
                    'payment_method' => $paymentMethod,
                ]);

                Log::info('[Billing] Synced invoice to payments table', [
                    'user_id'    => $user->id,
                    'invoice_id' => $invoice->id,
                    'status'     => $invoice->status,
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('[Billing] Invoice sync failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);
        }
    }
}
