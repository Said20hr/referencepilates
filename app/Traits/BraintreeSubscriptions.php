<?php

namespace App\Traits;

use App\Models\BraintreeSubscription;

use Carbon\Carbon;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Subscription;
use Laravel\Cashier\SubscriptionBuilder;
use \Laravel\Cashier\Concerns\ManagesSubscriptions;
use Stripe\Subscription as StripeSubscription;

trait BraintreeSubscriptions
{


    /**
     * Determine if the subscription is active.
     *
     * @return bool
     */
    public function active()
    {
        return ! $this->ended() && $this->status !== StripeSubscription::STATUS_ACTIVE ;
    }

    /**
     * Determine if the subscription is recurring and not on trial.
     *
     * @return bool
     */
    public function recurring()
    {
        return ! $this->onTrial() && ! $this->canceled();
    }


    /**
     * Determine if the subscription is no longer active.
     *
     * @return bool
     */
    public function canceled()
    {
        return ! is_null($this->ends_at);
    }
    /**
     * Determine if the subscription is no longer active.
     *
     * @return bool
     *
     * @deprecated Use canceled instead.
     */
    public function cancelled()
    {
        return $this->canceled();
    }

    /**
     * Determine if the subscription has ended and the grace period has expired.
     *
     * @return bool
     */
    public function ended()
    {
        return $this->canceled() && ! $this->braintreeOnGracePeriod();
    }



    /**
     * Determine if the subscription's trial has expired.
     *
     * @return bool
     */
    public function braintreeHasExpiredTrial()
    {
        return $this->trial_ends_at && $this->trial_ends_at->isPast();
    }
    /**
     * Filter query by on grace period.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return void
     */

    /**
     * Determine if the subscription is within its grace period after cancellation.
     *
     * @return bool
     */
    public function braintreeOnGracePeriod(): bool
    {
        return $this->ends_at && $this->ends_at->isFuture();
    }


    public function braintreeScopeOnGracePeriod(\Illuminate\Database\Eloquent\Builder $query)
    {
        $query->whereNotNull('ends_at')->where('ends_at', '>', Carbon::now());
    }

    /**
     * Force the trial to end immediately.
     *
     * This method must be combined with swap, resume, etc.
     *
     * @return $this
     */
    public function braintreeSkipTrial()
    {
        $this->trial_ends_at = null;

        return $this;
    }

    /**
     * Force the subscription's trial to end immediately.
     *
     * @return $this
     */
    public function braintreeEndTrial()
    {
        if (is_null($this->trial_ends_at)) {
            return $this;
        }
        $this->updateBraintreeSubscription([
            'trial_end' => 'now',
            'proration_behavior' => $this->prorateBehavior(),
        ]);

        $this->trial_ends_at = null;

        $this->save();

        return $this;
    }
    /**
     * Determine if the subscription is active, on trial, or within its grace period.
     *
     * @return bool
     */
    public function valid()
    {
        return $this->active() || $this->braintreeOnTrial() || $this->braintreeOnGracePeriod();
    }

    /**
     * Get a subscription instance by name.
     *
     * @param  string  $name
     * @return \Laravel\Cashier\Subscription|null
     */
    public function subscriptionBraintree($name = 'default')
    {
        return $this->braintreeSubscriptions->where('name', $name)->first();
    }

    public function braintreeCancel()
    {
        $braintreeSubscription = $this->update([
            'cancel_at_period_end' => true,
        ]);

        $this->status = 'Canceled';

        // If the user was on trial, we will set the grace period to end when the trial
        // would have ended. Otherwise, we'll retrieve the end of the billing period
        // period and make that the end of the grace period for this current user.
        if ($this->braintreeOnTrial()) {
            $this->ends_at = $this->trial_ends_at;
        } else {
            $this->ends_at = Carbon::createFromTimestamp(
                $braintreeSubscription->current_period_end
            );
        }

        $this->save();

        return $this;
    }



    public function braintreeOnTrial(string $name = 'default', $price = null): bool
    {
        if (func_num_args() === 0 && $this->braintreeOnGenericTrial()) {
            return true;
        }

        $subscription = $this->braintreeSubscription($name);

        if (! $subscription || ! $subscription->braintreeOnTrial()) {
            return false;
        }

        return ! $price || $subscription->hasPrice($price);
    }

    public function braintreeOnGenericTrial()
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }




}
