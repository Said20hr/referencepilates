<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminSubsCanceled extends Mailable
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
            $this->from('no_reply@referencepilates.com')
            ->to(env('MAIL_FROM_ADDRESS'))
            ->subject('Un abonnement a été annulé par un client :  (' . $this->mailInfo['firstName'] . ',' . $this->mailInfo['lastName'] . ',' . $this->mailInfo['email'] . ')')
            ->markdown('emails.adminSubsCanceled')
            ->with('mailInfo', $this->mailInfo);
    }
}
