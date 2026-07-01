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
        $this->registerBraintreeDirectives();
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
    //  BRAINTREE
    // ═══════════════════════════════════════════════════════════

    private function registerBraintreeDirectives(): void
    {
        /**
         * @braintreeSubscribedToProduct($plan)
         */
        Blade::if('braintreeSubscribedToProduct', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () =>
                $user->braintreeSubscribed($stripeName) &&
                $user->braintreeSubscription($stripeName)?->active()
            );
        });

        /**
         * @braintreeTrial($plan)
         */
        Blade::if('braintreeTrial', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () =>
                $user->braintreeSubscribed($stripeName) &&
                $user->braintreeSubscription($stripeName)?->onTrial()
            );
        });

        /**
         * @braintreeEnded($plan)
         */
        Blade::if('braintreeEnded', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () =>
                $user->braintreeSubscribed($stripeName) &&
                $user->braintreeSubscription($stripeName)?->ended()
            );
        });

        /**
         * @braintreeOnGracePeriod($plan)
         */
        Blade::if('braintreeOnGracePeriod', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () =>
                $user->braintreeSubscribed($stripeName) &&
                $user->braintreeSubscription($stripeName)?->onGracePeriod()
            );
        });

        /**
         * @braintreeSubscribe($plan)
         */
        Blade::if('braintreeSubscribe', function (mixed $plan): bool {
            $user = $this->user();
            if (! $user || ! $plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () => $user->braintreeSubscribed($stripeName));
        });

        /**
         * @braintreeSubscribed($plans)
         */
        Blade::if('braintreeSubscribed', function (mixed $plans): bool {
            $user = $this->user();
            if (! $user || empty($plans)) return false;

            return $this->safe(function () use ($user, $plans) {
                foreach ($plans as $plan) {
                    $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                    if ($user->braintreeSubscribed($stripeName)) return true;
                }
                return false;
            });
        });

        /**
         * @braintreeNotSubscribed($plans)
         */
        Blade::if('braintreeNotSubscribed', function (mixed $plans): bool {
            $user = $this->user();
            if (! $user || empty($plans)) return true;

            return $this->safe(function () use ($user, $plans) {
                foreach ($plans as $plan) {
                    $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                    if (
                        $user->braintreeSubscribed($stripeName) &&
                        ! $user->braintreeSubscription($stripeName)?->ended()
                    ) {
                        return false;
                    }
                }
                return true;
            });
        });
    }

    // ═══════════════════════════════════════════════════════════
    //  COMBINED (Stripe + Braintree)
    // ═══════════════════════════════════════════════════════════

    private function registerCombinedDirectives(): void
    {
        /**
         * @SubscribedToProduct($plan)
         * Active on either gateway.
         */
        Blade::if('SubscribedToProduct', function (mixed $plan): bool {
            return Blade::check('StripeSubscribedToProduct', $plan)
                || Blade::check('braintreeSubscribedToProduct', $plan);
        });

        /**
         * @Trial($plan)
         * On trial on either gateway.
         */
        Blade::if('Trial', function (mixed $plan): bool {
            return Blade::check('StripeTrial', $plan)
                || Blade::check('braintreeTrial', $plan);
        });

        /**
         * @Ended($plan)
         * Ended on either gateway.
         */
        Blade::if('Ended', function (mixed $plan): bool {
            return Blade::check('StripeEnded', $plan)
                || Blade::check('braintreeEnded', $plan);
        });

        /**
         * @onGracePeriod($plan)
         * On grace period on either gateway.
         */
        Blade::if('onGracePeriod', function (mixed $plan): bool {
            return Blade::check('StripeOnGracePeriod', $plan)
                || Blade::check('braintreeOnGracePeriod', $plan);
        });

        /**
         * @Subscribe($plan)
         * Has any subscription (active, trial, grace) on either gateway.
         */
        Blade::if('Subscribe', function (mixed $plan): bool {
            return Blade::check('StripeSubscribe', $plan)
                || Blade::check('braintreeSubscribe', $plan);
        });

        /**
         * @Subscribed($plans)
         * Subscribed to at least one plan on either gateway.
         */
        Blade::if('Subscribed', function (mixed $plans): bool {
            return Blade::check('StripeSubscribed', $plans)
                || Blade::check('braintreeSubscribed', $plans);
        });

        /**
         * @notSubscribed($plans)
         * Has NO valid subscription on EITHER gateway.
         */
        Blade::if('notSubscribed', function (mixed $plans): bool {
            return Blade::check('StripeNotSubscribed', $plans)
                && Blade::check('braintreeNotSubscribed', $plans);
        });
    }
}
