<?php

namespace App\Services;

use App\Models\User;
use App\Support\SiteAlert;
use App\Support\SubscriptionState;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Cashier;
use Laravel\Cashier\Subscription;
use Stripe\Exception\InvalidRequestException;
use Stripe\Subscription as StripeSubscription;

/**
 * Changes to a subscription that must reach Stripe before the site records
 * them. When Stripe does not confirm, StripeActionFailed is thrown and the
 * local row is left alone, so a member is never charged behind our back.
 */
class StripeSubscriptions
{
    public static function hasLiveKey(): bool
    {
        return (bool) preg_match('/^(sk|rk)_live_/', (string) config('cashier.secret'));
    }

    /** Ends the subscription now, in Stripe first. Stripe also stops collecting its unpaid invoices. */
    public function endNow(Subscription $subscription): void
    {
        $state = SubscriptionState::of($subscription);

        if (! SubscriptionState::isManual($subscription)) {
            $this->cancelInStripe($subscription->stripe_id);
        }

        $subscription->forceFill([
            // Tells the webhook that this one never started, so no "your subscription ended" email.
            'stripe_status' => $state === SubscriptionState::INCOMPLETE ? 'incomplete_expired' : 'canceled',
            'ends_at'       => now(),
        ])->save();
    }

    /** Ends everything Stripe could still charge this member for, including what the site doesn't know about. */
    public function endAllFor(User $user): void
    {
        $open = $user->subscriptions()->get()->filter(fn ($sub) => ! SubscriptionState::isManual($sub)
            && ! in_array(SubscriptionState::of($sub), [SubscriptionState::CANCELED, SubscriptionState::ENDED], true));

        foreach ($open as $subscription) {
            $this->endNow($subscription);
        }

        if ($user->stripe_id) {
            foreach ($this->openInStripe($user->stripe_id) as $stripeId) {
                $this->cancelInStripe($stripeId);
            }
        }
    }

    /** Moves the end of a running trial, in Stripe first. */
    public function extendTrial(Subscription $subscription, CarbonInterface $until): void
    {
        if (SubscriptionState::isManual($subscription)) {
            $subscription->forceFill(['trial_ends_at' => $until, 'ends_at' => $until])->save();

            return;
        }

        try {
            $subscription->extendTrial($until);
        } catch (\Throwable $e) {
            throw $this->failure('trial extension', $subscription->stripe_id, $e);
        }
    }

    /** Reads the real status from Stripe and saves it. False when Stripe gives no clear answer. */
    public function refresh(Subscription $subscription): bool
    {
        try {
            $remote = Cashier::stripe()->subscriptions->retrieve($subscription->stripe_id);
            $subscription->fill($this->attributesFrom($remote))->save();

            return true;
        } catch (\Throwable $e) {
            Log::warning('[Stripe] Could not read a subscription', ['stripe_id' => $subscription->stripe_id, 'message' => $e->getMessage()]);

            return false;
        }
    }

    /** The same fields Cashier's webhook keeps up to date. */
    public function attributesFrom(StripeSubscription $remote): array
    {
        $periodEnd = $remote->current_period_end ?? $remote->items->data[0]->current_period_end ?? null;

        $endsAt = match (true) {
            $remote->status === StripeSubscription::STATUS_CANCELED => $remote->ended_at ?? $remote->canceled_at ?? now()->timestamp,
            (bool) $remote->cancel_at_period_end                    => $remote->cancel_at ?? $periodEnd,
            default                                                 => $remote->cancel_at,
        };
        $date = fn (?int $timestamp) => $timestamp ? Carbon::createFromTimestamp($timestamp, config('app.timezone')) : null;

        return [
            'stripe_status' => $remote->status,
            'trial_ends_at' => $date($remote->trial_end),
            'ends_at'       => $date($endsAt),
        ];
    }

    private function cancelInStripe(string $stripeId): void
    {
        try {
            Cashier::stripe()->subscriptions->cancel($stripeId);
            Log::info('[Stripe] Subscription canceled', ['stripe_id' => $stripeId, 'by' => auth()->id()]);
        } catch (InvalidRequestException $e) {
            // Stripe answers this way when it is already canceled, but also for other
            // reasons: only a confirmed end counts.
            $this->confirmClosed($stripeId, $e);
        } catch (\Throwable $e) {
            throw $this->failure('cancel', $stripeId, $e);
        }
    }

    private function confirmClosed(string $stripeId, \Throwable $reason): void
    {
        try {
            $status = Cashier::stripe()->subscriptions->retrieve($stripeId)->status;
        } catch (InvalidRequestException $e) {
            // With test keys a live subscription also looks unknown, so it proves nothing.
            if ($e->getHttpStatus() !== 404 || ! self::hasLiveKey()) {
                throw $this->failure('cancel', $stripeId, $e);
            }
            SiteAlert::send('stripe-unknown:'.$stripeId, 'Un abonnement supprimé du site est introuvable dans Stripe', [
                'Abonnement Stripe : '.$stripeId,
                'Vérifiez dans Stripe que ce membre n\'est plus prélevé.',
            ]);

            return;
        } catch (\Throwable $e) {
            throw $this->failure('cancel', $stripeId, $e);
        }

        if (! in_array($status, ['canceled', 'incomplete_expired'], true)) {
            throw $this->failure('cancel', $stripeId, $reason);
        }
    }

    /** @return string[] ids of the customer's subscriptions that Stripe has not ended */
    private function openInStripe(string $customerId): array
    {
        try {
            // Without a status, Stripe lists every subscription that is not canceled.
            $list = Cashier::stripe()->subscriptions->all(['customer' => $customerId, 'limit' => 100]);

            return collect($list->data)->where('status', '!=', 'incomplete_expired')->pluck('id')->all();
        } catch (InvalidRequestException $e) {
            if ($e->getStripeCode() === 'resource_missing' || $e->getHttpStatus() === 404) {
                return []; // this customer does not exist in Stripe
            }
            throw $this->failure('list', $customerId, $e);
        } catch (\Throwable $e) {
            throw $this->failure('list', $customerId, $e);
        }
    }

    private function failure(string $action, string $stripeId, \Throwable $e): StripeActionFailed
    {
        Log::error("[Stripe] {$action} failed", ['stripe_id' => $stripeId, 'exception' => get_class($e), 'message' => $e->getMessage()]);

        return new StripeActionFailed($e->getMessage(), 0, $e);
    }
}
