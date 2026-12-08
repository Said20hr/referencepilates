<?php

namespace App\Filament\Pages;

use App\Settings\StripeSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;

/**
 * Lets an admin enter the Stripe keys of their own account.
 * Secrets are stored encrypted and never sent back to the browser.
 * Empty fields keep the saved key; with nothing saved the .env keys are used.
 */
class ManageStripe extends SettingsPage
{
    protected static string $settings = StripeSettings::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedKey;

    protected static ?string $navigationLabel = 'Paramètres Stripe';

    protected static ?string $title = 'Paramètres Stripe';

    protected static ?string $slug = 'parametres-stripe';

    protected static string|null|\UnitEnum $navigationGroup = 'Abonnements';

    protected static ?int $navigationSort = 5;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Clés de votre compte Stripe')
                ->description(new HtmlString(
                    'Vous les trouvez dans Stripe, menu <strong>Développeurs → Clés API</strong>. '
                    .'Laissez un champ secret vide pour garder la clé déjà enregistrée. '
                    .'Tant qu\'aucune clé n\'est enregistrée ici, le site utilise celles du fichier .env du serveur.'
                ))
                ->columns(1)
                ->schema([
                    TextInput::make('publishable_key')
                        ->label('Clé publiable')
                        ->placeholder('pk_live_…')
                        ->helperText($this->status('publishable_key', 'cashier.key'))
                        ->rule('nullable')
                        ->rule('regex:/^pk_(test|live)_[A-Za-z0-9]+$/')
                        ->validationMessages(['regex' => 'La clé publiable commence par pk_live_ ou pk_test_.'])
                        ->maxLength(255),

                    TextInput::make('secret_key')
                        ->label('Clé secrète')
                        ->password()
                        ->revealable()
                        ->autocomplete('new-password')
                        ->placeholder('sk_live_… (laisser vide pour garder la clé actuelle)')
                        ->helperText($this->status('secret_key', 'cashier.secret'))
                        ->rule('nullable')
                        ->rule('regex:/^(sk|rk)_(test|live)_[A-Za-z0-9]+$/')
                        ->validationMessages(['regex' => 'La clé secrète commence par sk_live_ ou sk_test_ (ou rk_ pour une clé restreinte).'])
                        ->maxLength(255),

                    TextInput::make('webhook_secret')
                        ->label('Secret du webhook')
                        ->password()
                        ->revealable()
                        ->autocomplete('new-password')
                        ->placeholder('whsec_… (laisser vide pour garder le secret actuel)')
                        ->helperText($this->status('webhook_secret', 'cashier.webhook.secret'))
                        ->rule('nullable')
                        ->rule('regex:/^whsec_[A-Za-z0-9]+$/')
                        ->validationMessages(['regex' => 'Le secret du webhook commence par whsec_.'])
                        ->maxLength(255),

                    Toggle::make('reset_to_env')
                        ->label('Effacer les clés enregistrées ici et revenir à celles du fichier .env')
                        ->default(false),
                ]),

            Section::make('Webhook à créer dans Stripe')
                ->description(new HtmlString(
                    'Dans Stripe, menu <strong>Développeurs → Webhooks</strong>, ajoutez un point de terminaison avec cette adresse :'
                    .'<br><code style="user-select:all;font-weight:600;">'.e(route('cashier.webhook')).'</code>'
                    .'<br>Événements : <code>customer.subscription.created</code>, <code>customer.subscription.updated</code>, '
                    .'<code>customer.subscription.deleted</code>, <code>customer.subscription.trial_will_end</code>, '
                    .'<code>customer.updated</code>, <code>customer.deleted</code>, <code>invoice.payment_succeeded</code>, '
                    .'<code>invoice.payment_failed</code>, <code>invoice.payment_action_required</code>, '
                    .'<code>payment_method.attached</code>, <code>payment_method.detached</code>. '
                    .'Copiez ensuite son « secret de signature » (whsec_…) dans le champ ci-dessus.'
                    .'<br><br><strong>Nouveau compte Stripe ?</strong> Créez aussi le produit et son prix mensuel dans Stripe, '
                    .'puis collez l\'identifiant du prix (price_…) dans <a href="'.e(url('admin/plans')).'" style="text-decoration:underline;">Formules</a>.'
                )),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('test')
                ->label('Tester la connexion à Stripe')
                ->icon(Heroicon::OutlinedSignal)
                ->color('gray')
                ->action(function () {
                    $secret = config('cashier.secret');
                    if (blank($secret)) {
                        Notification::make()->danger()->title('Aucune clé secrète configurée.')->send();

                        return;
                    }
                    try {
                        $account = (new \Stripe\StripeClient($secret))->accounts->retrieve();
                        $name = $account->settings?->dashboard?->display_name
                            ?: ($account->business_profile?->name ?: $account->email ?: $account->id);
                        Notification::make()->success()
                            ->title('Connexion réussie')
                            ->body('Compte Stripe : '.$name.' · mode '.(str_contains($secret, '_live_') ? 'réel (live)' : 'test'))
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()->danger()
                            ->title('Stripe refuse la clé secrète')
                            ->body('Vérifiez la clé copiée depuis Stripe. ('.class_basename($e).')')
                            ->send();
                    }
                }),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Secrets are never sent back to the browser.
        return [
            'publishable_key' => $data['publishable_key'] ?? null,
            'secret_key' => null,
            'webhook_secret' => null,
            'reset_to_env' => false,
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! empty($data['reset_to_env'])) {
            return ['publishable_key' => null, 'secret_key' => null, 'webhook_secret' => null];
        }

        $saved = app(StripeSettings::class);
        $out = [
            'publishable_key' => filled($data['publishable_key'] ?? null) ? trim($data['publishable_key']) : null,
            'secret_key' => filled($data['secret_key'] ?? null) ? trim($data['secret_key']) : $saved->secret_key,
            'webhook_secret' => filled($data['webhook_secret'] ?? null) ? trim($data['webhook_secret']) : $saved->webhook_secret,
        ];

        // The publishable and secret keys must be from the same mode (test or live).
        $pk = $out['publishable_key'] ?: config('cashier.key');
        $sk = $out['secret_key'] ?: config('cashier.secret');
        if ($pk && $sk && str_contains($pk, '_live_') !== str_contains($sk, '_live_')) {
            throw ValidationException::withMessages([
                'data.secret_key' => 'La clé publiable et la clé secrète doivent être toutes les deux en mode test, ou toutes les deux en mode réel (live).',
            ]);
        }

        return $out;
    }

    /** "Utilisée : clé enregistrée ici (pk_live_…a1b2)" style hint, never the full key. */
    private function status(string $field, string $configKey): HtmlString
    {
        try {
            $saved = app(StripeSettings::class)->{$field};
        } catch (\Throwable $e) {
            $saved = null;
        }
        $active = $saved ?: config($configKey);
        if (blank($active)) {
            return new HtmlString('<span style="color:#dc2626;">Aucune clé configurée.</span>');
        }
        $source = $saved ? 'enregistrée ici' : 'du fichier .env';
        $mode = str_contains($active, '_live_') ? ' · mode réel' : (str_contains($active, '_test_') ? ' · mode test' : '');

        return new HtmlString('Utilisée actuellement : clé '.$source.' <code>'.e(self::mask($active)).'</code>'.$mode);
    }

    public static function mask(string $key): string
    {
        $prefix = preg_match('/^[a-z]+_(test_|live_)?/', $key, $m) ? $m[0] : '';

        return $prefix.'••••'.substr($key, -4);
    }
}
