<?php

namespace App\Notifications;

use App\Models\PlannedSession;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** "Today in your programme" (morning) and "Your session starts soon" (reminder). */
class PlannedSessionEmail extends Notification
{
    use Queueable;

    public const MORNING  = 'morning';
    public const REMINDER = 'reminder';

    /** @param \Illuminate\Support\Collection<PlannedSession>|PlannedSession[] $sessions */
    public function __construct(public string $type, public $sessions) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $sessions = collect($this->sessions);
        $first = $sessions->first();

        return (new MailMessage)
            ->subject($this->subject($sessions))
            ->markdown('emails.planned-session', [
                'type'     => $this->type,
                'name'     => $notifiable->greetingName(),
                'sessions' => $sessions,
                'first'    => $first,
                'calendar' => route('dashboard.calendar'),
            ]);
    }

    private function subject($sessions): string
    {
        $first = $sessions->first();
        $title = $first->video?->title ?? 'votre séance';

        if ($this->type === self::REMINDER) {
            return 'Votre séance commence bientôt : '.$title;
        }

        return $sessions->count() > 1
            ? 'Aujourd\'hui, '.$sessions->count().' séances vous attendent'
            : 'Aujourd\'hui dans votre programme : '.$title;
    }

    public function toArray($notifiable): array
    {
        $first = collect($this->sessions)->first();

        return [
            'message' => $this->type === self::REMINDER
                ? 'Votre séance « '.($first->video?->title ?? '').' » commence bientôt'
                : 'Une séance est prévue aujourd\'hui dans votre programme',
            'url' => $first?->video ? route('dashboard.courses.show', $first->video->vimeo_link) : route('dashboard.calendar'),
        ];
    }
}
