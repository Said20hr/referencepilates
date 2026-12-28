<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminStartTrail extends Mailable
{
    use Queueable, SerializesModels;
    public $mailInfo;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mailInfo)
    {
        $this->mailInfo = $mailInfo;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return
            $this->to(config('mail.admin_address') ?: config('mail.from.address'))
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Un nouveau client commence la période d’essai gratuite : (' . $this->mailInfo['firstName'] . ',' . $this->mailInfo['lastName'] . ',' . $this->mailInfo['email'] . ')')
            ->markdown('emails.admin_start_free_trial')
            ->with('mailInfo', $this->mailInfo);
    }
}
