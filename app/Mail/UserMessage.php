<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserMessage extends Mailable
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
        return $this->to(config('mail.admin_address') ?: config('mail.from.address'))
            ->replyTo($this->mailInfo['email'], $this->mailInfo['name'] ?? null)
            ->subject('Question de '.($this->mailInfo['name'] ?? $this->mailInfo['email']).' : '.\Illuminate\Support\Str::limit((string) ($this->mailInfo['subject'] ?? ''), 60))
            ->markdown('emails.userMessage')
            ->with('mailInfo', $this->mailInfo);
    }
}
