<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent to admins when a member account keeps switching between devices on different networks. */
class AccountSharingSuspected extends Notification
{
    use Queueable;

    public function __construct(public User $member, public int $switches, public int $networks) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Compte possiblement partagé : '.$this->member->email)
            ->greeting('Alerte compte partagé')
            ->line("Le compte de {$this->member->name} ({$this->member->email}) a été ouvert {$this->switches} fois sur un nouvel appareil cette semaine, depuis {$this->networks} réseaux différents.")
            ->line("Un seul appareil reste connecté à la fois : chaque nouvelle connexion déconnecte l'appareil précédent.")
            ->action('Voir les connexions', url('/admin/account-logins?tableSearch='.urlencode($this->member->email)))
            ->line('Vous pouvez contacter le membre ou suspendre son accès si nécessaire.');
    }

    public function toArray($notifiable): array
    {
        return [
            'message'  => "Compte possiblement partagé : {$this->member->email} ({$this->switches} changements d'appareil, {$this->networks} réseaux)",
            'user_id'  => $this->member->id,
            'switches' => $this->switches,
            'networks' => $this->networks,
        ];
    }
}
