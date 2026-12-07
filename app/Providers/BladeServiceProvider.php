<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class BladeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->registerStripeDirectives();
        $this->registerCombinedDirectives();
    }

    public function boot(): void {}

    // ═══════════════════════════════════════════════════════════
    //  HELPERS
    // ═══════════════════════════════════════════════════════════

    private function user(): ?\App\Models\User
    {
        try {
            return auth()->check() ? auth()->user() : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function safe(callable $fn): bool
    {
        try {
            return (bool) $fn();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Core access check — mirrors the Paused middleware exactly.
     * Returns true if the user has at least one valid subscription right now.
     *
     * Valid means any of:
     *  - Admin (role_id = 1)
     *  - VIP days still running
     *  - Manual sub with no end date
     *  - Manual sub with future ends_at
     *  - Trial still active (trial_ends_at in the future, end-of-day aware)
     *  - Active/trialing/past_due with no ends_at (Stripe-managed recurring)
     *  - Any status with ends_at still in the future (grace period)
     */
    private function hasActiveAccess(\App\Models\User $user): bool
    {
        // Admin bypass
        if ($user->role_id === 1) return true;

        // VIP bypass
        if ($user->vip && $user->vip > Carbon::parse($user->created_at)->diffInDays(Carbon::now())) {
            return true;
        }

        $now = Carbon::now();

        foreach ($user->subs as $sub) {
            // Skip hard-canceled / incomplete
            if (in_array($sub->stripe_status, ['canceled', 'incomplete_expired', 'incomplete'])) {
                continue;
            }

            // Manual sub — admin-created, no Stripe
            if ($sub->stripe_status === 'manual') {
                if (is_null($sub->ends_at)) return true;
                if ($now->lte(Carbon::parse($sub->ends_at)->endOfDay())) return true;
                continue;
            }

            // Active trial
            if ($sub->trial_ends_at && $now->lte(Carbon::parse($sub->trial_ends_at)->endOfDay())) {
                return true;
            }

            // Stripe-managed recurring (no fixed end date)
            if (is_null($sub->ends_at) && in_array($sub->stripe_status, ['active', 'trialing', 'past_due'])) {
                return true;
            }

            // Still within ends_at (includes grace period)
            if ($sub->ends_at && $now->lte(Carbon::parse($sub->ends_at)->endOfDay())) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if a specific subscription is currently on trial.
     */
    private function isOnTrial(\App\Models\User $user, string $stripeName): bool
    {
        $now = Carbon::now();
        foreach ($user->subs as $sub) {
            if ($sub->name !== $stripeName) continue;
            if ($sub->trial_ends_at && $now->lte(Carbon::parse($sub->trial_ends_at)->endOfDay())) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check if a specific subscription has fully ended.
     */
    private function hasEnded(\App\Models\User $user, string $stripeName): bool
    {
        $now = Carbon::now();
        foreach ($user->subs as $sub) {
            if ($sub->name !== $stripeName) continue;
            if (in_array($sub->stripe_status, ['canceled', 'incomplete_expired'])) return true;
            if ($sub->ends_at && $now->gt(Carbon::parse($sub->ends_at)->endOfDay())) return true;
        }
        return false;
    }

    /**
     * Check if a specific subscription is on grace period
     * (canceled but ends_at still in the future).
     */
    private function isOnGracePeriod(\App\Models\User $user, string $stripeName): bool
    {
        $now = Carbon::now();
        foreach ($user->subs as $sub) {
            if ($sub->name !== $stripeName) continue;
            if (
                in_array($sub->stripe_status, ['canceled'])
                && $sub->ends_at
                && $now->lte(Carbon::parse($sub->ends_at)->endOfDay())
            ) {
                return true;
            }
        }
        return false;
    }

    // ═══════════════════════════════════════════════════════════
    //  STRIPE
    // ═══════════════════════════════════════════════════════════

    private function registerStripeDirectives(): void
    {
        /**
         * @StripeSubscribedToProduct($plan)
         * User has an active (non-trial) Stripe subscription to this product.
         */
        Blade::if('StripeSubscribedToProduct', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            return $this->safe(function () use ($user, $plan) {
                $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                // Active means: has access AND NOT on trial AND NOT on grace period
                return $this->hasActiveAccess($user)
                    && ! $this->isOnTrial($user, $stripeName)
                    && ! $this->isOnGracePeriod($user, $stripeName);
            });
        });

        /**
         * @StripeTrial($plan)
         * User has an active Stripe trial for this plan.
         */
        Blade::if('StripeTrial', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            return $this->safe(function () use ($user, $plan) {
                $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                return $this->isOnTrial($user, $stripeName);
            });
        });

        /**
         * @StripeEnded($plan)
         * User's Stripe subscription has fully ended.
         */
        Blade::if('StripeEnded', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            return $this->safe(function () use ($user, $plan) {
                $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                return $this->hasEnded($user, $stripeName);
            });
        });

        /**
         * @StripeOnGracePeriod($plan)
         * User canceled but is still within the grace period.
         */
        Blade::if('StripeOnGracePeriod', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            return $this->safe(function () use ($user, $plan) {
                $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                return $this->isOnGracePeriod($user, $stripeName);
            });
        });

        /**
         * @StripeSubscribe($plan)
         * User has any valid access for this plan (active, trial, or grace).
         */
        Blade::if('StripeSubscribe', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            return $this->safe(fn () => $this->hasActiveAccess($user));
        });

        /**
         * @StripeSubscribed($plans)
         * User is subscribed to at least one plan in the collection.
         */
        Blade::if('StripeSubscribed', function (mixed $plans): bool {
            $user = $this->user();
            if (! $user || empty($plans)) return false;

            return $this->safe(fn () => $this->hasActiveAccess($user));
        });

        /**
         * @StripeNotSubscribed($plans)
         * User has NO valid subscription right now.
         * Checks ends_at and trial_ends_at with endOfDay() to avoid false positives.
         */
        Blade::if('StripeNotSubscribed', function (mixed $plans): bool {
            $user = $this->user();
            if (! $user) return true;

            return $this->safe(fn () => ! $this->hasActiveAccess($user));
        });
    }

    // ═══════════════════════════════════════════════════════════
    //  SHORT NAMES (payments run on Stripe only)
    // ═══════════════════════════════════════════════════════════

    private function registerCombinedDirectives(): void
    {
        $aliases = [
            'SubscribedToProduct' => 'StripeSubscribedToProduct',
            'Trial'               => 'StripeTrial',
            'Ended'               => 'StripeEnded',
            'onGracePeriod'       => 'StripeOnGracePeriod',
            'Subscribe'           => 'StripeSubscribe',
            'Subscribed'          => 'StripeSubscribed',
            'notSubscribed'       => 'StripeNotSubscribed',
        ];

        foreach ($aliases as $name => $stripeName) {
            Blade::if($name, fn (mixed $plan): bool => Blade::check($stripeName, $plan));
        }
    }
}
