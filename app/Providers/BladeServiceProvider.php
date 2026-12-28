<?php

namespace App\Providers;

use App\Support\SubscriptionState;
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

    /** True when one of the member's subscriptions to this plan is in one of these states. */
    private function isIn(\App\Models\User $user, string $stripeName, string ...$states): bool
    {
        return $user->subscriptions()->where('type', $stripeName)->get()
            ->contains(fn ($sub) => in_array(SubscriptionState::of($sub), $states, true));
    }

    private function hasActiveAccess(\App\Models\User $user): bool
    {
        return $user->hasAccess();
    }

    private function isOnTrial(\App\Models\User $user, string $stripeName): bool
    {
        return $this->isIn($user, $stripeName, SubscriptionState::TRIAL);
    }

    private function hasEnded(\App\Models\User $user, string $stripeName): bool
    {
        return $this->isIn($user, $stripeName, SubscriptionState::ENDED, SubscriptionState::CANCELED);
    }

    /** Cancelled, but the paid period is not over. */
    private function isOnGracePeriod(\App\Models\User $user, string $stripeName): bool
    {
        return $this->isIn($user, $stripeName, SubscriptionState::GRACE);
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
