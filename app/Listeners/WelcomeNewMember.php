<?php

namespace App\Listeners;

use App\Models\User;
use App\Notifications\AdminAlert;
use App\Notifications\MemberEmail;
use Illuminate\Auth\Events\Registered;

class WelcomeNewMember
{
    public function handle(Registered $event): void
    {
        if (! $event->user instanceof User || (int) $event->user->role_id === 1) {
            return;
        }

        rescue(fn () => $event->user->notify(new MemberEmail(MemberEmail::WELCOME)));
        rescue(fn () => AdminAlert::sendToAdmins(AdminAlert::NEW_MEMBER, $event->user, [
            'lines' => ['Le membre doit encore confirmer son email et choisir un abonnement.'],
        ]));
    }
}
