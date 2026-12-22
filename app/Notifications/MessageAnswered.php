<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/** Sent to a member when Saïda or Cyrille answers their question. */
class MessageAnswered extends Notification
{
    use Queueable;

    public function __construct(public Appointment $message, public array $channels = ['mail', 'database']) {}

    public function via($notifiable): array
    {
        return $this->channels;
    }

    public function toMail($notifiable): MailMessage
    {
        $coach = $this->message->answeredBy?->name ?: 'Saïda et Cyrille';

        return (new MailMessage)
            ->subject('Réponse à votre question : '.Str::limit((string) $this->message->subject, 60))
            ->greeting('Bonjour '.$notifiable->greetingName().',')
            ->line("{$coach} a répondu à votre question.")
            ->line('**Votre question :** '.Str::limit((string) $this->message->question, 300))
            ->line('**Réponse :**')
            ->line((string) $this->message->answer)
            ->action('Voir la conversation', route('dashboard.contacts.index'))
            ->line('Belle pratique !');
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => 'Saïda et Cyrille ont répondu à votre question',
            'url'     => route('dashboard.contacts.index'),
            'appointment_id' => $this->message->id,
        ];
    }
}
