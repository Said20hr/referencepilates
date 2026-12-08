<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Short operational alerts for admins (email + the admin bell). */
class AdminAlert extends Notification
{
    use Queueable;

    public const NEW_MEMBER        = 'new_member';
    public const NEW_PAID          = 'new_paid';
    public const PAYMENT_FAILED    = 'payment_failed';
    public const SUBSCRIPTION_ENDED = 'subscription_ended';

    public function __construct(public string $type, public User $member, public array $data = []) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public static function sendToAdmins(string $type, User $member, array $data = []): void
    {
        $admins = User::where('role_id', 1)->get();

        if ($admins->isNotEmpty()) {
            \Illuminate\Support\Facades\Notification::send($admins, new static($type, $member, $data));
        }
    }

    private function headline(): string
    {
        $who = $this->member->name.' ('.$this->member->email.')';

        return match ($this->type) {
            self::NEW_MEMBER         => "Nouvelle inscription : {$who}",
            self::NEW_PAID           => "Nouvel abonnement payant : {$who}",
            self::PAYMENT_FAILED     => "Paiement échoué : {$who}".(isset($this->data['amount']) ? ' ('.$this->data['amount'].')' : ''),
            self::SUBSCRIPTION_ENDED => "Abonnement terminé : {$who}",
        };
    }

    public function toMail($notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->headline())
            ->greeting($this->headline());

        foreach ($this->data['lines'] ?? [] as $line) {
            $mail->line($line);
        }

        return $mail->action('Voir le membre', url('/admin/users?tableSearch='.urlencode($this->member->email)));
    }

    public function toArray($notifiable): array
    {
        return ['message' => $this->headline(), 'user_id' => $this->member->id, 'type' => $this->type];
    }
}
