<?php

namespace App\Observers;

use App\Models\AccessGrant;
use App\Notifications\AccessGranted;
use Illuminate\Support\Facades\Log;

/** Tells the member when they are given free access. */
class AccessGrantObserver
{
    public function created(AccessGrant $grant): void
    {
        $user = $grant->user;

        if (! $user || blank($user->email)) {
            return;
        }

        try {
            $user->notify(new AccessGranted($grant));
        } catch (\Throwable $e) {
            Log::warning('[AccessGrant] Welcome email failed', ['grant_id' => $grant->id, 'message' => $e->getMessage()]);
        }
    }
}
