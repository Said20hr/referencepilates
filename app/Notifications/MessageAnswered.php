<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/**
 * Sent when Saïda or Cyrille answers a message: to the member (email + their
 * space) or, for a contact-form visitor, by email to the address they gave.
 */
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
        $m = $this->message;
        $coach = $m->answeredBy?->firstName ?: config('mail.admin_name', 'Saïda');
        $isMember = (bool) $m->user_id;

        $mail = (new MailMessage)
            ->subject('Réponse à votre message : '.Str::limit((string) ($m->subject ?: 'votre question'), 60))
            ->greeting('Bonjour '.$m->senderFirstName().',')
            ->line("{$coach} a répondu à votre message.")
            ->line('**Réponse :**')
            ->line(new \Illuminate\Support\HtmlString(nl2br(e((string) $m->answer))))
            ->line('---')
            ->line('**Votre message du '.$m->created_at?->timezone('Europe/Paris')->format('d/m/Y à H:i').'**')
            ->line('**Sujet :** '.($m->subject ?: '—'))
            ->line(new \Illuminate\Support\HtmlString('<span style="color:#6b5d52">'.nl2br(e((string) $m->question)).'</span>'));

        if ($to = config('mail.admin_address')) {
            $mail->replyTo($to, config('mail.admin_name', 'Saïda'));
        }

        if ($isMember) {
            $mail->action('Voir la conversation', route('dashboard.contacts.index'));
        } else {
            $mail->line('Vous pouvez répondre directement à cet email.');
        }

        return $mail->salutation(new \Illuminate\Support\HtmlString('Belle pratique,<br>'.e($coach).' et l’équipe Référence Pilates'));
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
