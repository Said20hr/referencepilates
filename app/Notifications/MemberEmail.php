<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Account and billing emails to members, all in one place so they share the
 * same tone and layout. $type picks the email, $data fills it in.
 */
class MemberEmail extends Notification
{
    use Queueable;

    public const WELCOME           = 'welcome';
    public const RECEIPT           = 'receipt';
    public const PAYMENT_FAILED    = 'payment_failed';
    public const PAYMENT_RECOVERED = 'payment_recovered';
    public const TRIAL_CONVERTED   = 'trial_converted';
    public const TRIAL_ENDING      = 'trial_ending';
    public const SUBSCRIPTION_ENDED = 'subscription_ended';
    public const SUBSCRIPTION_RESUMED = 'subscription_resumed';
    public const SUBSCRIPTION_STARTED = 'subscription_started';
    public const ACCESS_ENDING     = 'access_ending';
    public const PROMO_ENDING      = 'promo_ending';
    public const CARD_EXPIRING     = 'card_expiring';
    public const PASSWORD_CHANGED  = 'password_changed';
    public const NEW_DEVICE        = 'new_device';

    public function __construct(public string $type, public array $data = []) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $d    = $this->data;
        $mail = (new MailMessage)->greeting('Bonjour '.$notifiable->greetingName().',');
        $billing = route('dashboard.billing.index');

        return match ($this->type) {
            self::WELCOME => $mail
                ->subject('Bienvenue chez Référence Pilates')
                ->line('Votre compte est créé, bienvenue dans la communauté Référence Pilates !')
                ->line('Saïda et Cyrille vous ont préparé des séances guidées pour tous les niveaux. Le plus simple pour commencer : les vidéos « Les indispensables », qui posent les bases (placement, respiration, alignement).')
                ->line('Astuce : planifiez vos séances dans « Mon programme », vous recevrez un rappel le jour J.')
                ->action('Découvrir les vidéos', route('dashboard.courses.index'))
                ->line('Belle pratique !'),

            self::RECEIPT => $mail
                ->subject('Votre paiement de '.$d['amount'].' est bien reçu')
                ->line('Merci ! Nous avons bien reçu votre paiement de **'.$d['amount'].'** le '.$d['date'].'.')
                ->when(! empty($d['card']), fn ($m) => $m->line('Carte utilisée : '.$d['card'].'.'))
                ->when(! empty($d['next']), fn ($m) => $m->line('Prochain prélèvement : le '.$d['next'].'.'))
                ->action('Voir mes factures', route('dashboard.historique.index'))
                ->when(! empty($d['receipt_url']), fn ($m) => $m->line('[Télécharger le reçu]('.$d['receipt_url'].')')),

            self::PAYMENT_FAILED => $mail
                ->subject('Votre paiement n\'a pas abouti')
                ->line('Le prélèvement de **'.$d['amount'].'** pour votre abonnement n\'a pas pu être effectué.')
                ->line('Cela arrive souvent avec une carte expirée ou un plafond atteint. Mettez à jour votre carte pour garder l\'accès à vos vidéos : le paiement sera retenté automatiquement.')
                ->action('Mettre à jour ma carte', $billing)
                ->line('Besoin d\'aide ? Répondez simplement à cet email.'),

            self::PAYMENT_RECOVERED => $mail
                ->subject('Tout est rentré dans l\'ordre')
                ->line('Votre paiement est passé : votre abonnement est de nouveau actif.')
                ->action('Reprendre mes séances', route('dashboard.courses.index')),

            self::TRIAL_CONVERTED => $mail
                ->subject('Votre abonnement a commencé')
                ->line('Votre période d\'essai est terminée et votre abonnement a bien démarré. Merci de votre confiance !')
                ->line('Vous gardez un accès illimité à toutes les vidéos. Vous pouvez gérer votre abonnement à tout moment depuis votre espace.')
                ->action('Mon abonnement', $billing),

            self::SUBSCRIPTION_STARTED => $mail
                ->subject('Votre abonnement a commencé')
                ->line('Votre abonnement Référence Pilates est actif. Merci de votre confiance !')
                ->line('Vous avez un accès illimité à toutes les vidéos. Vous pouvez gérer ou résilier votre abonnement à tout moment depuis votre espace.')
                ->action('Mon abonnement', $billing),

            self::ACCESS_ENDING => $mail
                ->subject('Votre accès se termine le '.$d['date'])
                ->line('Votre accès aux vidéos Référence Pilates se termine le **'.$d['date'].'**.')
                ->line('Pour continuer sans interruption, reprenez votre abonnement depuis votre espace avant cette date.')
                ->action('Mon abonnement', $billing),

            self::TRIAL_ENDING => $mail
                ->subject('Votre essai gratuit se termine le '.$d['date'])
                ->line('Votre période d\'essai se termine le **'.$d['date'].'**.')
                ->line('Vous n\'avez rien à faire pour continuer : votre abonnement démarrera automatiquement'.(! empty($d['amount']) ? ' à '.$d['amount'].' par mois' : '').'.')
                ->line('Si vous ne souhaitez pas continuer, vous pouvez résilier avant cette date depuis « Mon abonnement ».')
                ->action('Mon abonnement', $billing),

            self::SUBSCRIPTION_ENDED => $mail
                ->subject('Votre abonnement est terminé')
                ->line('Votre abonnement Référence Pilates est arrivé à son terme et l\'accès aux vidéos est désormais fermé.')
                ->line('Votre progression et votre programme sont conservés : si vous revenez, vous retrouverez tout où vous l\'aviez laissé.')
                ->action('Me réabonner', route('checkout.index'))
                ->line('Merci d\'avoir pratiqué avec nous.'),

            self::SUBSCRIPTION_RESUMED => $mail
                ->subject('Votre abonnement continue')
                ->line('C\'est noté : votre abonnement est réactivé et se renouvellera normalement.')
                ->action('Reprendre mes séances', route('dashboard.courses.index')),

            self::PROMO_ENDING => $mail
                ->subject('Votre tarif promotionnel se termine bientôt')
                ->line('Votre réduction prend fin après la période en cours.')
                ->line('À partir du **'.$d['date'].'**, votre abonnement repassera au tarif normal'.(! empty($d['amount']) ? ' de **'.$d['amount'].' par mois**' : '').'. Vous n\'avez rien à faire.')
                ->action('Mon abonnement', $billing),

            self::CARD_EXPIRING => $mail
                ->subject('Votre carte bancaire expire bientôt')
                ->line('La carte '.$d['card'].' enregistrée pour votre abonnement expire fin '.$d['expires'].'.')
                ->line('Pensez à la mettre à jour pour que votre accès aux vidéos continue sans interruption.')
                ->action('Mettre à jour ma carte', $billing),

            self::PASSWORD_CHANGED => $mail
                ->subject('Votre mot de passe a été modifié')
                ->line('Le mot de passe de votre compte Référence Pilates vient d\'être modifié ('.$d['date'].').')
                ->line('Si c\'est bien vous, tout va bien. Sinon, réinitialisez-le immédiatement et prévenez-nous.')
                ->action('Réinitialiser mon mot de passe', route('password.request')),

            self::NEW_DEVICE => $mail
                ->subject('Nouvelle connexion à votre compte')
                ->line('Votre compte vient d\'être ouvert sur un nouvel appareil : **'.$d['device'].'**, le '.$d['date'].'.')
                ->line('Pour rappel, un compte ne reste connecté que sur un appareil à la fois.')
                ->line('Si ce n\'était pas vous, changez votre mot de passe dès maintenant.')
                ->action('Changer mon mot de passe', route('password.request')),
        };
    }
}
