<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * Stripe keys entered by an admin. Empty values fall back to the .env keys
 * (STRIPE_KEY, STRIPE_SECRET, STRIPE_WEBHOOK_SECRET). Secrets are stored encrypted.
 */
class StripeSettings extends Settings
{
    public ?string $publishable_key = null;
    public ?string $secret_key = null;
    public ?string $webhook_secret = null;

    public static function group(): string
    {
        return 'stripe';
    }

    public static function encrypted(): array
    {
        return ['secret_key', 'webhook_secret'];
    }

    /** Puts the admin's keys into the Cashier config. Never breaks a request. */
    public static function apply(): void
    {
        try {
            $s = app(self::class);
            if (filled($s->publishable_key)) {
                config(['cashier.key' => $s->publishable_key]);
            }
            if (filled($s->secret_key)) {
                config(['cashier.secret' => $s->secret_key]);
            }
            if (filled($s->webhook_secret)) {
                config(['cashier.webhook.secret' => $s->webhook_secret]);
            }
        } catch (\Throwable $e) {
            // Table or settings not migrated yet, or APP_KEY changed: keep the .env keys.
        }
    }
}
