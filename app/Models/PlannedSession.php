<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PlannedSession extends Model
{
    public const DEFAULT_REMINDER = 30; // see config('planner.default_reminder')

    protected $fillable = [
        'user_id', 'video_id', 'scheduled_on', 'scheduled_at', 'reminder_minutes',
        'morning_sent_at', 'reminder_sent_at', 'completed_at',
    ];

    protected $casts = [
        'scheduled_on'     => 'date',
        'morning_sent_at'  => 'datetime',
        'reminder_sent_at' => 'datetime',
        'completed_at'     => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    /** "Now" in the members' time zone (Europe/Paris), where plans are entered. */
    public static function localNow(): Carbon
    {
        return now(config('planner.timezone'));
    }

    public function startsAt(): ?Carbon
    {
        return $this->scheduled_at
            ? Carbon::parse($this->scheduled_on->format('Y-m-d').' '.$this->scheduled_at, config('planner.timezone'))
            : null;
    }

    public function isToday(): bool
    {
        return $this->scheduled_on->format('Y-m-d') === static::localNow()->format('Y-m-d');
    }

    public function scopePending($query)
    {
        return $query->whereNull('completed_at');
    }

    /** Mark today's and overdue plans of this video as done once it has been watched. */
    public static function markWatched(int $userId, int $videoId): void
    {
        static::where('user_id', $userId)
            ->where('video_id', $videoId)
            ->whereNull('completed_at')
            ->whereDate('scheduled_on', '<=', static::localNow()->addDay()->toDateString())
            ->update(['completed_at' => now()]);
    }
}
