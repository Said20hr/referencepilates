<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\AccountSharing;
use Illuminate\Auth\Events\Login;

class StartMemberDeviceSession
{
    public function __construct(private AccountSharing $sharing) {}

    public function handle(Login $event): void
    {
        if ($event->user instanceof User && $event->guard === 'web') {
            $this->sharing->startSession($event->user, request());
        }
    }
}
