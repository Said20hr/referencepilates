<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminContact extends Mailable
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
        return $this->from($this->mailInfo['email'])
            ->to(env('MAIL_FROM_ADDRESS'))
            ->subject('Quelqu\'un vous a contacté')
            ->markdown('emails.admin_contact')
            ->with('mailInfo', $this->mailInfo);
    }

}
