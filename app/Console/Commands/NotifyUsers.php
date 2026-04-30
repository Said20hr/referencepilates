<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Video;
use Illuminate\Console\Command;
use App\Notifications\VideoRated;

class NotifyUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:notify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $users = User::all();
        $video = Video::find(1);
        foreach ($users as $user) {
            // $diffInDays = $user->deadline_date->diff(Carbon::now())->days;
            $user->notify(new VideoRated($video));
        }
        // return 0;
    }
}
