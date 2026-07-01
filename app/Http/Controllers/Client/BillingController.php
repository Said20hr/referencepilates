<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Subscription;

class BillingController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    //  Status resolver — mirrors Paused middleware & admin form exactly
    // ─────────────────────────────────────────────────────────────────

    private function resolveSubscriptionStatus(Subscription $sub): string
    {
        $now       = Carbon::now();
        $trialEnds = $sub->trial_ends_at ? Carbon::parse($sub->trial_ends_at) : null;
        $endsAt    = $sub->ends_at       ? Carbon::parse($sub->ends_at)       : null;

        if (in_array($sub->stripe_status, ['canceled', 'incomplete_expired'])) return 'canceled';
        if ($sub->stripe_status === 'past_due')                                return 'past_due';

        // Manual sub created by admin
        if ($sub->stripe_status === 'manual') {
            if (is_null($endsAt))               return 'manual_active';
            if ($now->lte($endsAt->endOfDay())) return 'manual_active';
            return 'manual_expired';
        }

        // Real Stripe sub
        if ($trialEnds && $now->lte($trialEnds->endOfDay())) return 'trial';
        if ($endsAt && $now->gt($endsAt->endOfDay()))        return 'ended';
        if ($endsAt && $now->diffInDays($endsAt->endOfDay(), false) <= 3) return 'grace';
        if ($sub->stripe_status === 'active')                return 'active';

        return 'ended';
    }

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
                $card            = $pm->card;
                $expiry          = Carbon::createFromDate($card->exp_year, $card->exp_month, 1)->endOfMonth();
                $expired         = $expiry->isPast();
                $daysUntilExpiry = now()->diffInDays($expiry, false);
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

        // ── Setup intent (only for real Stripe subs, not manual) ──
        $setupIntent = null;

        try {
            $setupIntent = $user->createSetupIntent();
        } catch (\Exception $e) {
            Log::warning('[Billing] Could not create setup intent: ' . $e->getMessage(), [
                'user_id' => $user->id,
            ]);
        }

        // ── Subscription state ────────────────────────────────────
        $subscription = $subscriptions->first();

        // Resolved state flags
        $isPastDue     = false;
        $isGrace       = false;
        $isTrial       = false;
        $isEnded       = false;
        $isActive      = false;
        $isManual      = false; // admin-created, no Stripe

        $statusLabel = '—';
        $statusColor = 'bg-gray-200 text-gray-700 border-gray-400';
        $iconBg      = 'bg-gray-500';
        $renewalDate = null;

        $trialProgress  = 0;
        $trialLeft      = 0;
        $trialLeftHuman = '';

        $graceProgress = 0;
        $graceDaysLeft = 0;

        $manualDaysLeft  = 0;
        $manualProgress  = 0;
        $manualExpiresAt = null;

        // ── VIP banner ────────────────────────────────────────────
        $vipActive    = false;
        $vipDaysLeft  = 0;
        $vipExpiresAt = null;

        $accountAgeDays = Carbon::parse($user->created_at)->diffInDays(Carbon::now());

        if ($user->vip > $accountAgeDays) {
            $vipActive    = true;
            $vipDaysLeft  = $user->vip - $accountAgeDays;
            $vipExpiresAt = now()->addDays($vipDaysLeft)->format('d/m/Y');
        }

        if ($subscription) {
            $resolvedStatus = $this->resolveSubscriptionStatus($subscription);

            $isPastDue = $resolvedStatus === 'past_due';
            $isGrace   = $resolvedStatus === 'grace';
            $isTrial   = $resolvedStatus === 'trial';
            $isEnded   = in_array($resolvedStatus, ['ended', 'canceled', 'manual_expired']);
            $isActive  = $resolvedStatus === 'active';
            $isManual  = $resolvedStatus === 'manual_active';

            // ── Status label / color / icon ───────────────────────
            $statusLabel = match ($resolvedStatus) {
                'past_due'      => 'Paiement en échec',
                'grace'         => 'Résiliée – Période de grâce',
                'trial'         => 'Essai gratuit en cours',
                'active'        => 'Actif',
                'manual_active' => 'Accès offert',
                'ended',
                'canceled',
                'manual_expired' => 'Expiré',
                default          => ucfirst($subscription->stripe_status ?? '—'),
            };

            $statusColor = match ($resolvedStatus) {
                'past_due'      => 'bg-red-100 text-red-900 border-red-400',
                'grace'         => 'bg-amber-100 text-amber-900 border-amber-400',
                'trial'         => 'bg-blue-100 text-blue-900 border-blue-400',
                'active'        => 'bg-teal-100 text-teal-900 border-teal-400',
                'manual_active' => 'bg-purple-100 text-purple-900 border-purple-400',
                default         => 'bg-gray-200 text-gray-700 border-gray-400',
            };

            $iconBg = match ($resolvedStatus) {
                'past_due'      => 'bg-red-700',
                'grace'         => 'bg-amber-600',
                'trial'         => 'bg-blue-700',
                'active'        => 'bg-teal-700',
                'manual_active' => 'bg-purple-700',
                default         => 'bg-gray-500',
            };

            // ── Renewal / end date ────────────────────────────────
            $renewalDate = match (true) {
                $isGrace   && $subscription->ends_at !== null       => $subscription->ends_at->format('d/m/Y'),
                $isTrial   && $subscription->trial_ends_at !== null => $subscription->trial_ends_at->format('d/m/Y'),
                $isManual  && $subscription->ends_at !== null       => $subscription->ends_at->format('d/m/Y'),
                $subscription->ends_at !== null                     => $subscription->ends_at->format('d/m/Y'),
                default                                             => null,
            };

            // ── Trial progress ────────────────────────────────────
            if ($isTrial && $subscription->trial_ends_at) {
                $trialTotal    = max(1, $subscription->created_at->diffInDays($subscription->trial_ends_at));
                $trialUsed     = min($trialTotal, $subscription->created_at->diffInDays(now()));
                $trialLeft     = max(0, (int) now()->diffInDays($subscription->trial_ends_at, false));
                $trialProgress = min(100, (int) round(($trialUsed / $trialTotal) * 100));

                $trialLeftHuman = match (true) {
                    $trialLeft <= 0  => "Expire aujourd'hui",
                    $trialLeft === 1 => 'Dernier jour !',
                    $trialLeft <= 3  => 'Plus que ' . $trialLeft . ' jours',
                    $trialLeft <= 7  => $trialLeft . ' jours restants',
                    default          => 'Fin le ' . $subscription->trial_ends_at->translatedFormat('d M'),
                };
            }

            // ── Grace progress ────────────────────────────────────
            if ($isGrace && $subscription->ends_at) {
                $graceDaysLeft = max(0, (int) now()->diffInDays($subscription->ends_at, false));
                $graceDaysTotal = 30;
                $graceProgress  = min(100, (int) round((($graceDaysTotal - $graceDaysLeft) / $graceDaysTotal) * 100));
            }

            // ── Manual access progress ────────────────────────────
            if ($isManual && $subscription->ends_at) {
                $endsAt          = Carbon::parse($subscription->ends_at)->endOfDay();
                $startsAt        = $subscription->created_at;
                $manualDaysLeft  = max(0, (int) now()->diffInDays($endsAt, false));
                $manualExpiresAt = $endsAt->format('d/m/Y');

                // Use hours for precision so a 1-day access shows correctly
                $totalHours      = max(1, $startsAt->diffInHours($endsAt));
                $usedHours       = min($totalHours, $startsAt->diffInHours(now()));
                $manualProgress  = min(100, (int) round(($usedHours / $totalHours) * 100));
            } elseif ($isManual && is_null($subscription->ends_at)) {
                $manualDaysLeft  = null;
                $manualExpiresAt = null;
                $manualProgress  = 0;
            }

            // Keep setupIntent for manual subs — user needs it to add a card
        }

        return view('client.subscription', compact(
            'subscriptions',
            'subscription',
            'plan',
            'payments',
            'paymentMethod',
            'setupIntent',
            // state flags
            'isPastDue',
            'isGrace',
            'isTrial',
            'isEnded',
            'isActive',
            'isManual',
            // labels
            'statusLabel',
            'statusColor',
            'iconBg',
            'renewalDate',
            // trial
            'trialProgress',
            'trialLeft',
            'trialLeftHuman',
            // grace
            'graceProgress',
            'graceDaysLeft',
            // manual
            'manualDaysLeft',
            'manualProgress',
            'manualExpiresAt',
            // vip
            'vipActive',
            'vipDaysLeft',
            'vipExpiresAt',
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

                if ($invoice->rawTotal() <= 0) continue;
                if (Payment::where('transaction_id', $invoice->id)->exists()) continue;

                $brand = $last4 = $expMonth = $expYear = '—';
                $receiptUrl = $paymentMethod = null;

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
                    'type'           => 'subscription',
                    'method'         => 'stripe',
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
