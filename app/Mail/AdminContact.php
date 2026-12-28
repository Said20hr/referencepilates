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
        // Sent from the site's own address (Hostinger refuses any other sender);
        // "Répondre" in the mail app goes straight to the visitor.
        return $this->to(config('mail.admin_address') ?: config('mail.from.address'))
            ->replyTo($this->mailInfo['email'], trim(($this->mailInfo['firstName'] ?? '').' '.($this->mailInfo['lastName'] ?? '')) ?: null)
            ->subject('Nouveau message de '.(trim(($this->mailInfo['firstName'] ?? '').' '.($this->mailInfo['lastName'] ?? '')) ?: $this->mailInfo['email']).' : '.\Illuminate\Support\Str::limit((string) ($this->mailInfo['subject'] ?? ''), 60))
            ->markdown('emails.admin_contact')
            ->with('mailInfo', $this->mailInfo);
    }

}
