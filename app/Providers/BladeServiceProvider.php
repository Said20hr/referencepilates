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

    /**
     * Returns the authenticated user or null.
     * Never throws — safe to use in every directive.
     */
    private function user(): ?\App\Models\User
    {
        try {
            return auth()->check() ? auth()->user() : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Safely call a callable — returns false on any exception.
     */
    private function safe(callable $fn): bool
    {
        try {
            return (bool) $fn();
        } catch (\Throwable) {
            return false;
        }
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
            if (!$user || !$plan) return false;

            return $this->safe(fn () =>
            $user->subscribedToProduct($plan->stripe_name ?? $plan)
            );
        });

        /**
         * @StripeTrial($plan)
         * User has an active Stripe trial.
         */
        Blade::if('StripeTrial', function (mixed $plan): bool {
            $user = $this->user();
            if (!$user || !$plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () =>
                $user->subscribed($stripeName) &&
                $user->subscription($stripeName)?->onTrial() === true
            );
        });

        /**
         * @StripeEnded($plan)
         * User's Stripe subscription has fully ended.
         */
        Blade::if('StripeEnded', function (mixed $plan): bool {
            $user = $this->user();
            if (!$user || !$plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () =>
                $user->subscribed($stripeName) &&
                $user->subscription($stripeName)?->ended() === true
            );
        });

        /**
         * @StripeOnGracePeriod($plan)
         * User cancelled but is still within the grace period.
         */
        Blade::if('StripeOnGracePeriod', function (mixed $plan): bool {
            $user = $this->user();
            if (!$user || !$plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () =>
                $user->subscribed($stripeName) &&
                $user->subscription($stripeName)?->onGracePeriod() === true
            );
        });

        /**
         * @StripeSubscribe($plan)
         * User has any Stripe subscription for this plan (active, trial, or grace).
         */
        Blade::if('StripeSubscribe', function (mixed $plan): bool {
            $user = $this->user();
            if (!$user || !$plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () => $user->subscribed($stripeName));
        });

        /**
         * @StripeSubscribed($plans)
         * User is subscribed to at least one plan in the collection.
         */
        Blade::if('StripeSubscribed', function (mixed $plans): bool {
            $user = $this->user();
            if (!$user || empty($plans)) return false;

            return $this->safe(function () use ($user, $plans) {
                foreach ($plans as $plan) {
                    $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                    if ($user->subscribed($stripeName)) {
                        return true;
                    }
                }
                return false;
            });
        });

        /**
         * @StripeNotSubscribed($plans)
         * User has NO active/valid Stripe subscription for any plan.
         *
         * Cases treated as "not subscribed":
         *  - Never subscribed
         *  - Subscription ended (ends_at < now)
         *  - Trial ended (trial_ends_at < now)
         *  - Subscription cancelled and grace period over
         */
        Blade::if('StripeNotSubscribed', function (mixed $plans): bool {
            $user = $this->user();
            if (!$user || empty($plans)) return true;

            return $this->safe(function () use ($user, $plans) {
                // Check via subs relationship (covers edge cases not caught by subscribed())
                $subs = $user->subs ?? collect();
                foreach ($subs as $sub) {
                    $endsAt      = $sub->ends_at      ? Carbon::parse($sub->ends_at)      : null;
                    $trialEndsAt = $sub->trial_ends_at ? Carbon::parse($sub->trial_ends_at) : null;

                    $trialExpired = $trialEndsAt && $trialEndsAt->isPast();
                    $subExpired   = $endsAt      && $endsAt->isPast();

                    // Still has valid access
                    if (!$trialExpired && !$subExpired) {
                        return false;
                    }
                }

                // Fallback: check via Cashier subscribed()
                foreach ($plans as $plan) {
                    $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                    if ($user->subscribed($stripeName)) {
                        $sub = $user->subscription($stripeName);
                        // Active (not ended, not grace period over)
                        if ($sub && !$sub->ended()) {
                            return false;
                        }
                    }
                }

                return true;
            });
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
            if (!$user || !$plan) return false;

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
            if (!$user || !$plan) return false;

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
            if (!$user || !$plan) return false;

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
            if (!$user || !$plan) return false;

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
            if (!$user || !$plan) return false;

            $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;

            return $this->safe(fn () => $user->braintreeSubscribed($stripeName));
        });

        /**
         * @braintreeSubscribed($plans)
         */
        Blade::if('braintreeSubscribed', function (mixed $plans): bool {
            $user = $this->user();
            if (!$user || empty($plans)) return false;

            return $this->safe(function () use ($user, $plans) {
                foreach ($plans as $plan) {
                    $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                    if ($user->braintreeSubscribed($stripeName)) {
                        return true;
                    }
                }
                return false;
            });
        });

        /**
         * @braintreeNotSubscribed($plans)
         */
        Blade::if('braintreeNotSubscribed', function (mixed $plans): bool {
            $user = $this->user();
            if (!$user || empty($plans)) return true;

            return $this->safe(function () use ($user, $plans) {
                foreach ($plans as $plan) {
                    $stripeName = $plan->stripe_name ?? $plan->name ?? $plan;
                    if (
                        $user->braintreeSubscribed($stripeName) &&
                        !$user->braintreeSubscription($stripeName)?->ended()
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
         *
         * Both must return true (not subscribed) for this to be true.
         */
        Blade::if('notSubscribed', function (mixed $plans): bool {
            return Blade::check('StripeNotSubscribed', $plans)
                && Blade::check('braintreeNotSubscribed', $plans);
        });
    }
}
