<?php
namespace App\Traits;

use App\Models\BraintreeSubscription;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Subscription;
use Laravel\Cashier\SubscriptionBuilder;

trait ManagesBraintreeSubscriptions
{
    /**
     * Determine if the Braintree model has a given subscription.
     *
     * @param string $name
     * @param string|null $price
     * @return bool
     */
    public function braintreeSubscribed(string $name = 'default', string $price = null): bool
    {
        $subscription = $this->braintreeSubscription($name);

        if (! $subscription || ! $subscription->valid()) {
            return false;

        }

        return ! $price || $subscription->hasPrice($price);
    }

    /**
     * Get a subscription instance by name.
     *
     * @param  string  $name
     * @return \Laravel\Cashier\Subscription|null
     */
    public function braintreeSubscription($name = 'default')
    {
        return $this->braintreeSubscriptions->where('name', $name)->first();
    }

    /**
     * Get all of the subscriptions for the Stripe model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function braintreeSubscriptions()
    {
        return $this->hasMany(BraintreeSubscription::class,'user_id')->orderBy('created_at', 'desc');
    }

    /**
     * Determine if the Stripe model is on a "generic" trial at the model level.
     *
     * @return bool
     */
    public function braintreeOnGenericTrial(): bool
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }
    /**
     * Get the ending date of the trial.
     *
     * @param  string  $name
     * @return \Illuminate\Support\Carbon|null
     */
    public function braintreeTrialEndsAt($name = 'default')
    {
        if (func_num_args() === 0 && $this->braintreeOnGenericTrial()) {
            return $this->trial_ends_at;
        }

        if ($subscription = $this->braintreeSubscription($name)) {
            return $subscription->trial_ends_at;
        }
        return $this->trial_ends_at;
    }

    /**
     * Determine if the Stripe model is on a "generic" trial at the model level.
     *
     * @return bool
     */
    public function braintreeOnGeneric()
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    /**
     * Determine if the subscription is within its grace period after cancellation.
     *
     * @return bool
     */
    public function braintreeOnGracePeriod(): bool
    {
        return $this->ends_at && $this->ends_at->isFuture();
    }

    /**
     * Determine if the Stripe model is actively subscribed to one of the given products.
     *
     * @param string|string[] $products
     * @param string $name
     * @return bool
     */
    public function braintreeSubscribedToProduct(array|string $products, string $name = 'default'): bool
    {
        $subscription = $this->braintreeSubscription($name);

        if( $subscription  && $subscription->valid())
        {
            return true;
        }



        return false;
    }

    /**
     * Determine if the subscription is within its trial period.
     *
     * @return bool
     */
    public function braintreeOnTrial()
    {
        return $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

}
