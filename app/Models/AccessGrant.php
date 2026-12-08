<?php

namespace App\Models;

use App\Observers\AccessGrantObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Free access to the videos for a limited time, given by an admin. It ends by itself. */
#[ObservedBy(AccessGrantObserver::class)]
class AccessGrant extends Model
{
    protected $fillable = ['user_id', 'starts_at', 'ends_at', 'reason', 'granted_by', 'revoked_at', 'last_reminder'];

    protected $casts = [
        'starts_at'  => 'datetime',
        'ends_at'    => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function grantedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('revoked_at')
            ->where('starts_at', '<=', now())
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', now()));
    }

    public function isActive(): bool
    {
        return $this->revoked_at === null
            && $this->starts_at <= now()
            && ($this->ends_at === null || $this->ends_at->isFuture());
    }
}
