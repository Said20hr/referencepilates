<?php

namespace App\Filament\Pages;

use App\Mail\RenderedEmail;
use App\Mail\StartFreeTrial;
use App\Mail\SubsCanceled;
use App\Mail\VideoAdded;
use App\Notifications\MemberEmail;
use BackedEnum;
use Filament\Actions\Action;
use App\Models\SiteContent;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Text;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Mail;

/** Site settings hub for admins: account, shortcuts and test emails. */
class ManageSite extends Page
{
    protected string $view = 'filament.pages.manage-site';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Paramètres du site';

    protected static ?string $title = 'Paramètres du site';

    protected static ?string $slug = 'parametres';

    protected static string|null|\UnitEnum $navigationGroup = 'Paramètres';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    /** Emails an admin can send to themselves to check them. */
    public static function emails(): array
    {
        return [
            'welcome' => 'Bienvenue (après inscription)',
            'trial' => "Début de l'essai gratuit",
            'trial_ending' => "Fin d'essai proche",
            'trial_converted' => 'Essai terminé, abonnement commencé',
            'receipt' => 'Reçu de paiement',
            'payment_failed' => 'Paiement refusé',
            'payment_recovered' => 'Paiement régularisé',
            'card_expiring' => 'Carte bientôt expirée',
            'canceled' => 'Abonnement résilié',
            'subscription_ended' => 'Abonnement terminé',
            'subscription_resumed' => 'Abonnement repris',
            'promo_ending' => 'Fin de code promo',
            'video_added' => 'Nouvelle vidéo',
            'verify' => "Vérification de l'adresse email",
            'reset' => 'Réinitialisation du mot de passe',
            'password_changed' => 'Mot de passe modifié',
            'new_device' => 'Connexion depuis un nouvel appareil',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('profile')
                ->label('Mon compte et mot de passe')
                ->icon(Heroicon::OutlinedUserCircle)
                ->color('gray')
                ->url(fn () => filament()->getProfileUrl()),
            Action::make('authBackground')
                ->label('Image de la page de connexion')
                ->icon(Heroicon::OutlinedPhoto)
                ->color('gray')
                ->modalHeading('Image de fond : connexion et inscription')
                ->modalDescription('Photo affichée derrière les pages de connexion, d’inscription, de mot de passe oublié et de connexion à l’administration.')
                ->modalSubmitActionLabel('Enregistrer')
                ->fillForm(fn () => ['image' => SiteContent::valueFor('auth.background')])
                ->schema([
                    Text::make('Actuellement : '.(SiteContent::valueFor('auth.background') ? 'image personnalisée' : 'image d’origine')),
                    FileUpload::make('image')
                        ->label('Nouvelle image')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('site-settings/auth')
                        ->maxSize(5120)
                        ->helperText('JPG, PNG ou WEBP, 5 Mo maximum. Format paysage conseillé (au moins 1920 px de large). Laissez vide pour revenir à l’image d’origine.'),
                ])
                ->action(function (array $data) {
                    $path = $data['image'] ?? null;
                    $row = SiteContent::firstOrNew(['key' => 'auth.background']);
                    $row->fill([
                        'type' => 'image',
                        'previous_value' => $row->value,
                        'value' => $path,
                        'updated_by' => auth()->id(),
                    ]);
                    $path ? $row->save() : ($row->exists ? $row->delete() : null);

                    Notification::make()->success()
                        ->title($path ? 'Image de connexion mise à jour' : 'Image d’origine rétablie')->send();
                }),
            Action::make('testEmail')
                ->label('Envoyer un email de test')
                ->icon(Heroicon::OutlinedEnvelope)
                ->modalHeading('Envoyer un email de test')
                ->modalDescription('Recevez un exemple de l’email choisi pour vérifier son apparence. Les données affichées sont fictives.')
                ->modalSubmitActionLabel('Envoyer')
                ->schema([
                    Select::make('type')->label('Email')->options(self::emails())->required()->native(false)->default('welcome'),
                    TextInput::make('to')->label('Envoyer à')->email()->required()->default(fn () => auth()->user()->email),
                ])
                ->action(function (array $data) {
                    try {
                        $this->sendTest($data['type'], $data['to']);
                        Notification::make()->success()->title('Email envoyé à '.$data['to'])->body('Pensez à regarder dans les spams.')->send();
                    } catch (\Throwable $e) {
                        report($e);
                        Notification::make()->danger()->title("L'email n'a pas pu partir")->body('Vérifiez la configuration d’envoi des emails (MAIL_…) sur le serveur.')->send();
                    }
                }),
        ];
    }

    public function sendTest(string $type, string $to): void
    {
        $user = auth()->user();
        $info = ['firstName' => $user->firstName ?: 'Camille', 'lastName' => $user->lastName ?: 'Martin', 'email' => $to,
            'title' => 'Pilates Tapis · Niveau essentiel', 'name' => 'Pilates Tapis · Niveau essentiel'];
        $sample = ['amount' => '14,90 €', 'card' => 'Visa •••• 4242', 'date' => now()->addDays(3)->translatedFormat('j F Y'),
            'next' => now()->addMonth()->translatedFormat('j F Y'), 'expires' => now()->addMonth()->format('m/Y'),
            'device' => 'iPhone · Safari', 'receipt_url' => url('/')];

        $mailable = match ($type) {
            'trial' => new StartFreeTrial($info),
            'canceled' => new SubsCanceled($info),
            'video_added' => new VideoAdded($info),
            default => null,
        };
        if ($mailable) {
            Mail::to($to)->send($mailable);

            return;
        }

        $message = match ($type) {
            'verify' => (new VerifyEmail)->toMail($user),
            'reset' => (new ResetPassword('exemple'))->toMail($user),
            default => (new MemberEmail($type, $sample))->toMail($user),
        };

        Mail::to($to)->send(new RenderedEmail('[Test] '.$message->subject, (string) $message->render()));
    }

    public function getViewData(): array
    {
        return [
            'mailer' => config('mail.default'),
            'from' => config('mail.from.address'),
            'fromName' => config('mail.from.name'),
            'stripeMode' => str_contains((string) config('cashier.secret'), '_live_') ? 'réel (live)' : 'test',
        ];
    }
}
