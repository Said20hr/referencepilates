<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Carbon::setLocale(config('app.locale','fr'));

        // Stripe keys saved by an admin in "Paramètres Stripe" replace the .env keys.
        \App\Settings\StripeSettings::apply();

        // A late payer keeps access while Stripe retries the payment.
        \Laravel\Cashier\Cashier::keepPastDueSubscriptionsActive();

        // Security alert: too many wrong passwords on one account.
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Lockout::class, function ($event) {
            $email = (string) $event->request->input('email');
            \App\Support\SiteAlert::send('lockout:'.strtolower($email), 'Trop de tentatives de connexion échouées', [
                'Compte visé : '.($email ?: 'inconnu'),
                'Adresse IP : '.$event->request->ip(),
                'La connexion est bloquée quelques minutes. Si ce n\'est pas le membre lui-même, quelqu\'un essaie peut-être de deviner son mot de passe.',
            ]);
        });

    }
}
