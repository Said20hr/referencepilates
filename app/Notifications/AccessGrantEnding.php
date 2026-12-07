<?php

namespace App\Notifications;

use App\Models\AccessGrant;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Free access ends in 7 days, tomorrow, or has just ended. */
class AccessGrantEnding extends Notification
{
    use Queueable;

    /** @param  '7d'|'1d'|'ended'  $stage */
    public function __construct(public AccessGrant $grant, public string $stage) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $date = $this->grant->ends_at->translatedFormat('j F Y');
        $mail = (new MailMessage)->greeting('Bonjour '.($notifiable->firstName ?: $notifiable->name).',');

        return match ($this->stage) {
            '7d' => $mail->subject('Votre accès offert se termine dans 7 jours')
                ->line("Votre accès offert à Référence Pilates se termine le {$date}.")
                ->line('Abonnez-vous dès maintenant pour continuer vos séances sans interruption.')
                ->action("M'abonner", route('checkout.index'))
                ->line('Votre progression et vos vidéos vues sont conservées.'),
            '1d' => $mail->subject('Votre accès offert se termine demain')
                ->line("Votre accès offert se termine demain, le {$date}.")
                ->action('Continuer ma pratique', route('checkout.index'))
                ->line('Votre progression reste enregistrée dans tous les cas.'),
            default => $mail->subject('Votre accès offert est terminé')
                ->line("Votre accès offert s'est terminé le {$date}.")
                ->line('Vous pouvez reprendre à tout moment : votre progression vous attend.')
                ->action("M'abonner", route('checkout.index')),
        };
    }
}
