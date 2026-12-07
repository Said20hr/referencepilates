<?php

namespace App\Console\Commands;

use App\Models\AccessGrant;
use App\Models\User;
use App\Notifications\AccessGrantEnding;
use Illuminate\Console\Command;

/**
 * Daily: emails members whose free access ends in 7 days, tomorrow, or ended in the
 * last 3 days. Each stage is sent once per grant (last_reminder). Members who pay,
 * or who have a longer free access, are not told it is ending.
 */
class RemindAccessGrants extends Command
{
    protected $signature = 'access:remind {--dry-run : List who would be emailed, send nothing}';

    protected $description = 'Email reminders before and when a free access period ends';

    private const ORDER = ['' => 0, '7d' => 1, '1d' => 2, 'ended' => 3];

    public function handle(): int
    {
        $sent = 0;

        AccessGrant::query()
            ->whereNull('revoked_at')
            ->whereNotNull('ends_at')
            ->whereBetween('ends_at', [now()->subDays(3), now()->addDays(7)])
            ->where(fn ($q) => $q->whereNull('last_reminder')->orWhere('last_reminder', '!=', 'ended'))
            ->with('user')
            ->each(function (AccessGrant $grant) use (&$sent) {
                $stage = match (true) {
                    $grant->ends_at->isPast()               => 'ended',
                    $grant->ends_at->lte(now()->addDay())   => '1d',
                    default                                 => '7d',
                };

                if (self::ORDER[$stage] <= self::ORDER[$grant->last_reminder ?? '']) {
                    return;
                }

                $user = $grant->user;

                if ($user && filled($user->email) && ! $this->hasOtherAccess($user, $grant)) {
                    $this->line(sprintf('%s → %s (%s)', $stage, $user->email, $grant->ends_at->toDateString()));

                    if (! $this->option('dry-run')) {
                        $user->notify(new AccessGrantEnding($grant, $stage));
                    }

                    $sent++;
                }

                if (! $this->option('dry-run')) {
                    $grant->forceFill(['last_reminder' => $stage])->save();
                }
            });

        $this->info(($this->option('dry-run') ? 'Would send ' : 'Sent ').$sent.' reminder(s).');

        return self::SUCCESS;
    }

    /** A member who pays, or holds a longer grant, should not be told their access is ending. */
    private function hasOtherAccess(User $user, AccessGrant $grant): bool
    {
        if ($user->hasPaidSubscription()) {
            return true;
        }

        return $user->accessGrants()->active()->whereKeyNot($grant->id)
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', $grant->ends_at))
            ->exists();
    }
}
