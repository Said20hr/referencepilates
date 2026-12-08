<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // Empty on purpose: the site keeps using the .env keys until an admin enters new ones.
        $this->migrator->add('stripe.publishable_key', null);
        $this->migrator->addEncrypted('stripe.secret_key', null);
        $this->migrator->addEncrypted('stripe.webhook_secret', null);
    }
};
