<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Support\SiteAlert;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Cashier;
use Stripe\Exception\ApiErrorException;
use Stripe\Exception\AuthenticationException;
use Stripe\Exception\InvalidRequestException;
use Stripe\Exception\PermissionException;
use Stripe\Subscription as StripeSubscription;

/**
 * Asks Stripe for the real status of every subscription the site believes is
 * open and past its trial, and saves the answer. A missed webhook would
 * otherwise leave "trialing" (and free access) in place forever.
 *
 * It only reads from Stripe. Without a clear answer from Stripe (test or
 * missing keys, unknown subscription, network error) the row is left as it is.
 */
class CheckStripeSubscriptions extends Command
{
    protected $signature = 'subscriptions:check {--dry-run : Show what would change without saving}';

    protected $description = 'Update open subscriptions with their real status in Stripe';

    public function handle(): int
    {
        if (! preg_match('/^(sk|rk)_live_/', (string) config('cashier.secret'))) {
            $this->warn('No live Stripe key: nothing checked, nothing changed.');

            return self::SUCCESS;
        }

        $stripe = Cashier::stripe();
        $checked = $changed = 0;
        $unknown = $failed = [];

        $open = Subscription::where('stripe_id', 'like', 'sub_%')
            ->whereNull('ends_at')
            ->whereIn('stripe_status', ['trialing', 'active', 'past_due'])
            ->where(fn ($q) => $q->whereNull('trial_ends_at')->orWhere('trial_ends_at', '<=', now()));

        foreach ($open->lazyById(100) as $subscription) {
            try {
                $remote = $stripe->subscriptions->retrieve($subscription->stripe_id);
            } catch (AuthenticationException|PermissionException $e) {
                $this->error('Stripe refused the key: '.$e->getMessage());
                Log::error('[Subscriptions check] Stripe refused the key', ['message' => $e->getMessage()]);

                return self::FAILURE;
            } catch (InvalidRequestException $e) {
                $e->getHttpStatus() === 404 ? $unknown[] = $subscription->id : $failed[] = $subscription->id;
                continue;
            } catch (ApiErrorException $e) {
                $failed[] = $subscription->id;
                continue;
            }

            $checked++;
            $before = $subscription->stripe_status;
            $subscription->fill($this->attributesFrom($remote));

            if (! $subscription->isDirty()) {
                continue;
            }

            $changed++;
            $this->line("Subscription {$subscription->id}: {$before} -> {$subscription->stripe_status}");

            if (! $this->option('dry-run')) {
                $subscription->save();
                Log::info('[Subscriptions check] Updated from Stripe', [
                    'subscription_id' => $subscription->id,
                    'before'          => $before,
                    'after'           => $subscription->stripe_status,
                    'ends_at'         => $subscription->ends_at?->toDateTimeString(),
                ]);
            }
        }

        $this->report($checked, $changed, $unknown, $failed);

        return self::SUCCESS;
    }

    /** The same fields Cashier's webhook keeps up to date. */
    private function attributesFrom(StripeSubscription $remote): array
    {
        $periodEnd = $remote->current_period_end ?? $remote->items->data[0]->current_period_end ?? null;

        $endsAt = match (true) {
            $remote->status === StripeSubscription::STATUS_CANCELED => $remote->ended_at ?? $remote->canceled_at ?? now()->timestamp,
            (bool) $remote->cancel_at_period_end                    => $remote->cancel_at ?? $periodEnd,
            default                                                 => $remote->cancel_at,
        };

        return [
            'stripe_status' => $remote->status,
            'trial_ends_at' => $this->date($remote->trial_end),
            'ends_at'       => $this->date($endsAt),
        ];
    }

    private function date(?int $timestamp): ?Carbon
    {
        return $timestamp ? Carbon::createFromTimestamp($timestamp, config('app.timezone')) : null;
    }

    private function report(int $checked, int $changed, array $unknown, array $failed): void
    {
        $verb = $this->option('dry-run') ? 'would change' : 'changed';
        $this->info("Checked: {$checked}, {$verb}: {$changed}, unknown to Stripe: ".count($unknown).', not reached: '.count($failed));

        if (! $unknown && ! $failed) {
            return;
        }

        Log::warning('[Subscriptions check] Left unchanged', ['unknown' => $unknown, 'failed' => $failed]);

        if ($unknown && ! $this->option('dry-run')) {
            SiteAlert::send('subscriptions-unknown', 'Des abonnements du site sont introuvables dans Stripe', [
                count($unknown).' abonnement(s) à vérifier dans Stripe. L\'accès de ces membres n\'a pas été modifié.',
                'Numéros dans l\'administration : '.implode(', ', $unknown),
            ], 60 * 24 * 7);
        }
    }
}
