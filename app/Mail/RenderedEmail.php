<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

/** Sends an already-rendered email (used for the admin's test emails). */
class RenderedEmail extends Mailable
{
    public function __construct(public string $subjectLine, public string $body) {}

    public function build(): static
    {
        return $this->subject($this->subjectLine)->html($this->body);
    }
}
