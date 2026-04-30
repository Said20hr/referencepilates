<?php

namespace App\Jobs;

use App\Models\User;
use App\Mail\VideoAdded;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $mailInfo;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($mailInfo)
    {
        $this->mailInfo = $mailInfo;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // $users = User::where('role_id', '2')->get();
        // $users = User::query()
        //     ->whereHas('subscriptions', function ($query) {
        //         $query->active();
        //     })
        //     ->get();
        // Log::debug($users);
        foreach ($this->mailInfo as $mailInfo) {
            Mail::to($mailInfo['email'])->send(new VideoAdded($mailInfo));
        }
    }
}
