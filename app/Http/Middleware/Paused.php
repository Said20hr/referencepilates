<?php

namespace App\Http\Middleware;

use App\Models\Plan;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Paused
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return abort(403);
        }

        $user = Auth::user();

        // ── Admins always pass ────────────────────────────────────────────
        if ($user->role_id === 1) {
            return $next($request);
        }

        // ── VIP bypass — user has a vip day count that hasn't expired ─────
        if ($user->vip && $user->vip > Carbon::parse($user->created_at)->diffInDays(Carbon::now())) {
            return $next($request);
        }

        // ── Free access given by an admin ─────────────────────────────────
        if ($user->accessGrants()->active()->exists()) {
            return $next($request);
        }

        // ── Check all subscriptions for any valid access ──────────────────
        $now = Carbon::now();

        foreach ($user->subs as $sub) {

            // Skip hard-canceled or incomplete
            if (in_array($sub->stripe_status, ['canceled', 'incomplete_expired', 'incomplete'])) {
                continue;
            }

            // Manual subscription created by admin — check ends_at or grant access if no end date
            if ($sub->stripe_status === 'manual') {
                if (is_null($sub->ends_at)) {
                    return $next($request); // open-ended manual sub
                }
                if ($now->lte(Carbon::parse($sub->ends_at)->endOfDay())) {
                    return $next($request); // manual sub still within end date
                }
                continue;
            }

            // Active trial — trial_ends_at is in the future
            if ($sub->trial_ends_at && $now->lte(Carbon::parse($sub->trial_ends_at)->endOfDay())) {
                return $next($request);
            }

            // Active subscription — no end date set (recurring, Stripe manages it)
            if (is_null($sub->ends_at) && in_array($sub->stripe_status, ['active', 'trialing', 'past_due'])) {
                return $next($request);
            }

            // Active subscription — ends_at set but still in the future (grace period included)
            if ($sub->ends_at && $now->lte(Carbon::parse($sub->ends_at)->endOfDay())) {
                return $next($request);
            }

            // If we reach here, this subscription has expired — check the next one
        }

        // No valid subscription found — redirect to billing
        return redirect()->route('dashboard.billing.index');
    }
}
