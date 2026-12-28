<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminSubsEnd extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return
            $this->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Un client a commencé l’abonnement, il a terminé sa période d’essai : (' . $this->mailInfo['firstName'] . ',' . $this->mailInfo['lastName'] . ',' . $this->mailInfo['email'] . ')')
            ->markdown('emails.adminSubsEnd')
            ->with('mailInfo', $this->mailInfo);
    }
}
