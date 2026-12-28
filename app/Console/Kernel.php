<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\NotifyUsers;

class Kernel extends ConsoleKernel
{



    // protected $commands = [
    //     NotifyUsers::class,
    // ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('users:notify')->everyMinute();
        $schedule->command('access:remind')->dailyAt('09:00')->withoutOverlapping();
        $schedule->command('planner:notify')->everyFiveMinutes()->withoutOverlapping();
        $schedule->command('cards:remind')->monthlyOn(1, '10:00')->withoutOverlapping();
        $schedule->command('subscriptions:check')->dailyAt('04:30')->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
