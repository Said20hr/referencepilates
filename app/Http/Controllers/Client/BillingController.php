<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Plan;
use App\Services\StripeSubscriptions;
use App\Support\SubscriptionState;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Subscription;

class BillingController extends Controller
{
    // ── index ─────────────────────────────────────────────────────────

    public function index()
    {
        $user = auth()->user();
        $plan = Plan::first();

        // ── Sync Stripe invoices → local payments table ───────────
        $cacheKey = 'stripe_sync_' . $user->id;

        if (! Cache::has($cacheKey)) {
            $this->syncStripeInvoices($user, $plan);
            Cache::put($cacheKey, true, now()->addMinutes(5));
        }

        $this->refreshDoubtfulSubscriptions($user);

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
        $subscriptions = Subscription::where('user_id', $user->id)->latest()->get();
        $subscription  = SubscriptionState::main($subscriptions);

        // A first payment that was never confirmed is not a subscription yet.
        if ($subscription && SubscriptionState::of($subscription) === SubscriptionState::INCOMPLETE) {
            $subscription = null;
        }

        // Resolved state flags
        $isPastDue     = false;
        $isUnpaid      = false; // past due, and Stripe stopped retrying: no access
        $nextAmount    = null;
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

        if ($user->vipDaysLeft() > 0) {
            $vipActive    = true;
            $vipDaysLeft  = $user->vipDaysLeft();
            $vipExpiresAt = now()->addDays($vipDaysLeft)->format('d/m/Y');
        }

        if ($subscription) {
            $resolvedStatus = SubscriptionState::of($subscription);

            $isUnpaid  = $resolvedStatus === 'unpaid';
            $isPastDue = $isUnpaid || $resolvedStatus === 'past_due';
            $isGrace   = $resolvedStatus === 'grace';
            $isTrial   = $resolvedStatus === 'trial';
            $isEnded   = in_array($resolvedStatus, ['ended', 'canceled', 'manual_ended']);
            $isActive  = $resolvedStatus === 'active';
            $isManual  = $resolvedStatus === 'manual';

            // ── Status label / color / icon ───────────────────────
            $statusLabel = match ($resolvedStatus) {
                'past_due'      => 'Paiement en échec',
                'unpaid'        => 'Impayé – Accès suspendu',
                'grace'         => 'Résiliée – Période de grâce',
                'trial'         => 'Essai gratuit en cours',
                'active'        => 'Actif',
                'manual'        => 'Accès offert',
                'ended',
                'canceled',
                'manual_ended'  => 'Expiré',
                default          => ucfirst($subscription->stripe_status ?? '—'),
            };

            $statusColor = match ($resolvedStatus) {
                'past_due', 'unpaid' => 'bg-red-100 text-red-900 border-red-400',
                'grace'         => 'bg-amber-100 text-amber-900 border-amber-400',
                'trial'         => 'bg-blue-100 text-blue-900 border-blue-400',
                'active'        => 'bg-teal-100 text-teal-900 border-teal-400',
                'manual'        => 'bg-purple-100 text-purple-900 border-purple-400',
                default         => 'bg-gray-200 text-gray-700 border-gray-400',
            };

            $iconBg = match ($resolvedStatus) {
                'past_due', 'unpaid' => 'bg-red-700',
                'grace'         => 'bg-amber-600',
                'trial'         => 'bg-blue-700',
                'active'        => 'bg-teal-700',
                'manual'        => 'bg-purple-700',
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

            // ── Next charge, as Stripe will make it (promo price included) ──
            if (($isActive || $isTrial) && ! $isManual) {
                $next        = $this->nextCharge($user, $subscription);
                $nextAmount  = $next['amount'] ?? null;
                $renewalDate = $isTrial ? $renewalDate : ($next['date'] ?? null);
            }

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
                $graceDaysTotal = max(30, $graceDaysLeft);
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
            'isUnpaid',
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
            'nextAmount',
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

                if ($subscription && in_array(SubscriptionState::of($subscription), ['past_due', 'unpaid'], true)) {
                    $paid = $this->retryOutstandingInvoice($user, $subscription);
                    Cache::forget('stripe_sync_' . $user->id);

                    return $paid
                        ? redirect()->route('dashboard.billing.index')
                            ->with('success', 'Votre carte est à jour et votre paiement est passé. Merci !')
                        : redirect()->route('dashboard.billing.index')
                            ->withErrors(['payment' => 'Votre nouvelle carte est enregistrée, mais le paiement en attente n\'a pas pu être effectué. Essayez une autre carte ou contactez votre banque.']);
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

    private function retryOutstandingInvoice($user, $subscription): bool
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

                // Nothing left to pay: Stripe may already have collected it.
                app(StripeSubscriptions::class)->refresh($subscription);

                return SubscriptionState::of($subscription) === SubscriptionState::ACTIVE;
            }

            $stripe->invoices->pay($invoices->data[0]->id, [
                'payment_method' => $user->defaultPaymentMethod()?->id,
            ]);

            Log::info('[Billing] Outstanding invoice retried successfully', [
                'user_id'    => $user->id,
                'invoice_id' => $invoices->data[0]->id,
            ]);

            // Access comes back at once, without waiting for the webhook.
            app(StripeSubscriptions::class)->refresh($subscription);

            return true;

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

        return false;
    }

    /**
     * Asks Stripe about the rows a missed webhook would leave wrong: a trial past
     * its end, or a first payment that was being confirmed.
     */
    private function refreshDoubtfulSubscriptions($user): void
    {
        foreach ($user->subscriptions()->get() as $sub) {
            $doubtful = ! SubscriptionState::isManual($sub) && ($sub->stripe_status === 'incomplete'
                || ($sub->stripe_status === 'trialing' && ! $sub->ends_at && $sub->trial_ends_at?->isPast()));

            if ($doubtful) {
                app(StripeSubscriptions::class)->refresh($sub);
            }
        }
    }

    /** @return array{amount:string,date:?string}|null amount and date of the next charge */
    private function nextCharge($user, Subscription $subscription): ?array
    {
        $key = 'stripe_next_charge_' . $subscription->id;

        if (! Cache::has($key)) {
            try {
                $invoice = Cashier::stripe()->invoices->upcoming([
                    'customer'     => $user->stripe_id,
                    'subscription' => $subscription->stripe_id,
                ]);
                $at = $invoice->next_payment_attempt ?? $invoice->period_end ?? null;
                Cache::put($key, [
                    'amount' => number_format($invoice->amount_due / 100, 2, ',', ' ') . ' €',
                    'date'   => $at ? Carbon::createFromTimestamp($at, config('app.timezone'))->format('d/m/Y') : null,
                ], now()->addMinutes(10));
            } catch (\Exception $e) {
                Log::warning('[Billing] Could not read the next charge: ' . $e->getMessage(), ['user_id' => $user->id]);

                return null;
            }
        }

        return Cache::get($key);
    }

    private function syncStripeInvoices($user, $plan): void
    {
        try {
            $invoices = $user->invoicesIncludingPending();

            foreach ($invoices as $invoice) {

                if ($invoice->rawTotal() <= 0) continue;

                $known = Payment::where('transaction_id', $invoice->id)->first();
                if ($known) {
                    // Saved while it was still waiting for payment, paid since.
                    if (! $known->status && $invoice->status === 'paid') {
                        $known->update(['status' => true]);
                    }
                    continue;
                }

                $brand = '—';
                $last4 = $expMonth = $expYear = 0; // integer columns
                $receiptUrl = null;
                $paymentMethod = '—'; // required column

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
                    'transaction_id' => $invoice->id,
                    'url_stripe'     => $receiptUrl,
                    'brand'          => $brand,
                    'last4'          => $last4,
                    'exp_month'      => $expMonth,
                    'exp_year'       => $expYear,
                    'amount'         => round($invoice->rawTotal() / 100, 2),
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
