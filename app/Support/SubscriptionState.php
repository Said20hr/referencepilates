<?php

namespace App\Support;

use Carbon\Carbon;
use Laravel\Cashier\Subscription;

/**
 * Where a subscription stands today. The video access, the member's billing
 * page, the checkout and the admin screens all ask here, so that they can
 * never disagree.
 */
class SubscriptionState
{
    public const TRIAL = 'trial';                 // free trial running
    public const ACTIVE = 'active';               // renews every month
    public const GRACE = 'grace';                 // cancelled, access kept until ends_at
    public const PAST_DUE = 'past_due';           // payment failed, Stripe is retrying
    public const UNPAID = 'unpaid';               // Stripe stopped retrying, nothing cancelled
    public const INCOMPLETE = 'incomplete';       // first payment never confirmed
    public const MANUAL = 'manual';               // given by an admin, no Stripe
    public const MANUAL_ENDED = 'manual_ended';
    public const ENDED = 'ended';
    public const CANCELED = 'canceled';

    /** The member can watch the videos. */
    public const WITH_ACCESS = [self::TRIAL, self::ACTIVE, self::GRACE, self::PAST_DUE, self::MANUAL];

    /** Still open in Stripe: a second subscription would charge the member twice. */
    public const OPEN_IN_STRIPE = [self::TRIAL, self::ACTIVE, self::GRACE, self::PAST_DUE, self::UNPAID];

    /** Best first: which one to show when a member has several. */
    private const PRIORITY = [
        self::PAST_DUE, self::ACTIVE, self::TRIAL, self::GRACE, self::MANUAL, self::UNPAID,
        self::ENDED, self::CANCELED, self::MANUAL_ENDED, self::INCOMPLETE,
    ];

    public static function of(Subscription $sub): string
    {
        if (in_array($sub->stripe_status, ['canceled', 'incomplete_expired'], true)) {
            return self::CANCELED;
        }

        if (self::isManual($sub)) {
            // Older manual trials were saved without an end date: the trial end is the end.
            $end = $sub->ends_at ?? $sub->trial_ends_at;

            return ! $end || self::notOver($end) ? self::MANUAL : self::MANUAL_ENDED;
        }

        if ($sub->stripe_status === 'incomplete') {
            return self::INCOMPLETE;
        }

        if ($sub->ends_at) {
            return self::notOver($sub->ends_at) ? self::GRACE : self::ENDED;
        }

        return match ($sub->stripe_status) {
            'past_due' => self::PAST_DUE,
            'unpaid', 'paused' => self::UNPAID,
            // A trial past its end with no news from Stripe stays open: Stripe may be charging
            // the member, so they must be able to cancel. subscriptions:check settles it.
            'trialing', 'active' => $sub->trial_ends_at && self::notOver($sub->trial_ends_at) ? self::TRIAL : self::ACTIVE,
            default => self::ENDED,
        };
    }

    /** Name and colour of a state in the admin. */
    public static function label(string $state): string
    {
        return match ($state) {
            self::TRIAL => "Période d'essai",
            self::ACTIVE => 'Abonné',
            self::GRACE => 'Résilié, accès en cours',
            self::PAST_DUE => 'Paiement en retard',
            self::UNPAID => 'Impayé',
            self::INCOMPLETE => 'Paiement non confirmé',
            self::MANUAL => 'Manuel',
            self::CANCELED => 'Annulé',
            default => 'Expiré',
        };
    }

    public static function color(string $state): string
    {
        return match ($state) {
            self::TRIAL => 'info',
            self::ACTIVE => 'success',
            self::GRACE => 'warning',
            self::INCOMPLETE, self::MANUAL => 'gray',
            default => 'danger',
        };
    }

    public static function isManual(Subscription $sub): bool
    {
        return $sub->stripe_status === 'manual' || blank($sub->stripe_id) || str_starts_with($sub->stripe_id, 'manual');
    }

    public static function givesAccess(Subscription $sub): bool
    {
        return in_array(self::of($sub), self::WITH_ACCESS, true);
    }

    public static function isOpenInStripe(Subscription $sub): bool
    {
        return in_array(self::of($sub), self::OPEN_IN_STRIPE, true);
    }

    /** The subscription that matters most among several, the newest when they are equal. */
    public static function main(iterable $subscriptions): ?Subscription
    {
        return collect($subscriptions)
            ->sortBy([
                fn ($a, $b) => array_search(self::of($a), self::PRIORITY) <=> array_search(self::of($b), self::PRIORITY),
                fn ($a, $b) => [$b->created_at, $b->id] <=> [$a->created_at, $a->id],
            ])
            ->first();
    }

    /** Dates count until the end of the day. */
    private static function notOver($date): bool
    {
        return Carbon::now()->lte(Carbon::parse($date)->endOfDay());
    }
}
