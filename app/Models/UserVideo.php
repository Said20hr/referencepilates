<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserVideo extends Model
{
    use HasFactory;

    /** A video counts as seen once the member reaches this share of it. */
    public const COMPLETE_AT = 90;

    protected $table = 'user_video';

    protected $fillable = [
        'user_id', 'video_id', 'seen', 'completed', 'date', 'video_name',
        'progress', 'position', 'last_watched_at',
    ];

    protected $casts = [
        'seen'            => 'boolean',
        'completed'       => 'boolean',
        'last_watched_at' => 'datetime',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isSeen(): bool
    {
        return $this->seen || $this->completed;
    }

    public function isInProgress(): bool
    {
        return ! $this->isSeen() && $this->progress > 0;
    }

    /** 'seen', 'progress' or 'new'. */
    public function state(): string
    {
        return $this->isSeen() ? 'seen' : ($this->isInProgress() ? 'progress' : 'new');
    }
}
