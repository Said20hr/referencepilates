<?php

namespace App\Http\Middleware;

use App\Models\Plan;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Checkout
{
    /**
     * Days of access to allow after a payment goes past_due before blocking.
     * Stripe's Smart Retry can recover the payment during this window.
     */
    private const PAST_DUE_GRACE_DAYS = 3;

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // ── Not authenticated ─────────────────────────────────────
        if (! Auth::check()) {
            return abort(403);
        }

        $user = auth()->user();

        // ── Admins always pass through ────────────────────────────
        if ($user->role_id === 1) {
            return $next($request);
        }

        // ── VIP bypass ────────────────────────────────────────────
        // $user->vip holds the number of VIP days granted at registration.
        // As long as days-since-creation is still within that window, grant access.
        if ($this->userHasActiveVip($user)) {
            return $next($request);
        }

        // ── Free access given by an admin ─────────────────────────────────
        if ($user->accessGrants()->active()->exists()) {
            return $next($request);
        }

        // ── Resolve the plan ──────────────────────────────────────
        $plan = Plan::first();

        if (! $plan) {
            Log::warning('[Checkout Middleware] No plan found in DB — redirecting to checkout');
            return redirect()->route('checkout.index');
        }

        // ── Resolve the subscription ──────────────────────────────
        $subscription = $user->subscription($plan->stripe_name);

        if (! $subscription) {
            return redirect()->route('checkout.index');
        }

        $status = $subscription->stripe_status;

        // ── active / trialing / on grace period ──────────────────
        // Cashier's valid() returns true for: active, trialing, and canceled-
        // but-still-within-the-paid-period (onGracePeriod).
        if ($subscription->valid()) {
            return $next($request);
        }

        // ── past_due ──────────────────────────────────────────────
        // Stripe is retrying the invoice. Allow a short window so the user
        // can update their card and recover without losing access immediately.
        if ($status === 'past_due') {
            return $this->handlePastDue($request, $next, $user, $subscription);
        }

        // ── incomplete ───────────────────────────────────────────
        // The subscription was created but 3DS confirmation was never completed.
        if ($status === 'incomplete') {
            Log::info('[Checkout Middleware] Subscription incomplete (3DS pending)', [
                'user_id' => $user->id,
            ]);
            return redirect()->route('checkout.index')
                ->withErrors([
                    'payment' => 'Votre paiement est incomplet. Veuillez finaliser la vérification de sécurité.',
                ]);
        }

        // ── incomplete_expired ────────────────────────────────────
        // The 23-hour window for completing 3DS passed — subscription is dead.
        if ($status === 'incomplete_expired') {
            Log::info('[Checkout Middleware] Subscription incomplete_expired', [
                'user_id' => $user->id,
            ]);
            return redirect()->route('checkout.index')
                ->withErrors([
                    'payment' => 'Votre session de paiement a expiré. Veuillez recommencer.',
                ]);
        }

        // ── unpaid ────────────────────────────────────────────────
        // All Stripe retries failed. Stripe has stopped retrying.
        if ($status === 'unpaid') {
            Log::warning('[Checkout Middleware] Subscription unpaid — all retries exhausted', [
                'user_id' => $user->id,
            ]);
            return redirect()->route('dashboard.billing.index')
                ->withErrors([
                    'subscription' => 'Votre abonnement est impayé suite à plusieurs échecs de paiement. '
                        . 'Veuillez mettre à jour votre moyen de paiement pour rétablir votre accès.',
                ]);
        }

        // ── canceled / ended / anything else ─────────────────────
        Log::info('[Checkout Middleware] Subscription not valid', [
            'user_id' => $user->id,
            'status'  => $status,
        ]);

        return redirect()->route('checkout.index');
    }

    // ─────────────────────────────────────────────────────────────────
    //  Helpers
    // ─────────────────────────────────────────────────────────────────

    /**
     * VIP days granted at registration vs days elapsed since account creation.
     */
    private function userHasActiveVip($user): bool
    {
        if (! $user->vip || $user->vip <= 0) {
            return false;
        }

        $daysSinceCreation = Carbon::parse($user->created_at)->diffInDays(Carbon::now());

        return $user->vip > $daysSinceCreation;
    }

    /**
     * past_due handler.
     *
     * Stripe will retry the invoice automatically (Smart Retries).
     * We allow access for PAST_DUE_GRACE_DAYS so the user can update
     * their card before losing access. After that, we gate them to
     * the billing page only.
     */
    private function handlePastDue(Request $request, Closure $next, $user, $subscription)
    {
        // Use the timestamp when the subscription last changed status.
        // updated_at is refreshed by Cashier every time a webhook updates the record.
        $pastDueSince    = Carbon::parse($subscription->updated_at);
        $daysPastDue     = $pastDueSince->diffInDays(now());

        Log::warning('[Checkout Middleware] Subscription past_due', [
            'user_id'      => $user->id,
            'days_past_due' => $daysPastDue,
            'grace_window'  => self::PAST_DUE_GRACE_DAYS,
        ]);

        // Still within the grace window — let them through with a session warning.
        if ($daysPastDue <= self::PAST_DUE_GRACE_DAYS) {
            session()->flash(
                'billing_warning',
                'Votre dernier paiement a échoué. Veuillez mettre à jour votre carte bancaire '
                . 'dans les prochains jours pour éviter la suspension de votre accès.'
            );
            return $next($request);
        }

        // Grace window exhausted — redirect to billing page only.
        // The user can still update their card from there.
        return redirect()->route('dashboard.billing.index')
            ->withErrors([
                'subscription' => 'Votre accès a été suspendu suite à un échec de paiement. '
                    . 'Veuillez mettre à jour votre moyen de paiement pour rétablir votre accès.',
            ]);
    }
}
