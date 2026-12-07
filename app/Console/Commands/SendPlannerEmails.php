<?php

namespace App\Console\Commands;

use App\Models\PlannedSession;
use App\Models\UserVideo;
use App\Notifications\PlannedSessionEmail;
use Illuminate\Console\Command;

/**
 * Runs every five minutes:
 *  - the morning email listing today's planned sessions (once per member and day),
 *  - a reminder N minutes before a session that has a time.
 * A session already watched is marked done and gets no email.
 */
class SendPlannerEmails extends Command
{
    protected $signature = 'planner:notify';

    protected $description = 'Send planner morning emails and pre-session reminders';

    public function handle(): int
    {
        $now   = PlannedSession::localNow();
        $today = $now->format('Y-m-d');

        $sessions = PlannedSession::with(['user', 'video'])
            ->whereDate('scheduled_on', $today)
            ->whereNull('completed_at')
            ->get();

        $this->completeWatched($sessions);
        $sessions = $sessions->whereNull('completed_at');

        $morning = 0;
        $reminders = 0;

        if ($now->format('H:i') >= config('planner.morning_at')) {
            $sessions->whereNull('morning_sent_at')
                ->filter(fn ($s) => $s->user && $s->video && $s->video->available)
                ->groupBy('user_id')
                ->each(function ($group) use (&$morning) {
                    rescue(fn () => $group->first()->user->notify(new PlannedSessionEmail(PlannedSessionEmail::MORNING, $group->values())));
                    PlannedSession::whereIn('id', $group->pluck('id'))->update(['morning_sent_at' => now()]);
                    $morning++;
                });
        }

        foreach ($sessions as $session) {
            $startsAt = $session->startsAt();
            if (! $startsAt || ! $session->reminder_minutes || $session->reminder_sent_at || ! $session->user || ! $session->video) {
                continue;
            }

            $remindAt = $startsAt->copy()->subMinutes($session->reminder_minutes);
            // Due, and the session hasn't started more than 15 minutes ago.
            if ($now->gte($remindAt) && $now->lt($startsAt->copy()->addMinutes(15))) {
                rescue(fn () => $session->user->notify(new PlannedSessionEmail(PlannedSessionEmail::REMINDER, collect([$session]))));
                $session->update(['reminder_sent_at' => now()]);
                $reminders++;
            }
        }

        $this->info("Morning emails: {$morning}, reminders: {$reminders}");

        return self::SUCCESS;
    }

    /** A video finished today (or since it was planned) counts as done. */
    private function completeWatched($sessions): void
    {
        foreach ($sessions as $session) {
            $watched = UserVideo::where('user_id', $session->user_id)
                ->where('video_id', $session->video_id)
                ->where(fn ($q) => $q->where('seen', 1)->orWhere('completed', 1))
                ->whereDate('date', '>=', $session->created_at->toDateString())
                ->exists();

            if ($watched) {
                $session->update(['completed_at' => now()]);
            }
        }
    }
}
