<?php

namespace App\Notifications;

use App\Models\AccessGrant;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccessGranted extends Notification
{
    use Queueable;

    public function __construct(public AccessGrant $grant) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $until = $this->grant->ends_at
            ? 'jusqu\'au '.$this->grant->ends_at->translatedFormat('j F Y')
            : 'sans date de fin';

        return (new MailMessage)
            ->subject('Votre accès offert à Référence Pilates')
            ->greeting('Bonjour '.($notifiable->firstName ?: $notifiable->name).',')
            ->line("L'équipe Référence Pilates vous offre l'accès à toutes les vidéos, {$until}.")
            ->line("Aucune carte bancaire n'est nécessaire : connectez-vous et commencez dès maintenant.")
            ->action('Voir les vidéos', route('dashboard.courses.index'))
            ->line('Belle pratique !');
    }
}
