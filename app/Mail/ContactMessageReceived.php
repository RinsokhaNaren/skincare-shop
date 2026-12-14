<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessageReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $email,
        public string $contactSubject,
        public string $messageBody,
    ) {
    }

    public function build()
    {
        return $this->subject('Contact Form: ' . $this->contactSubject)
            ->replyTo($this->email, $this->name)
            ->markdown('emails.contact.received');
    }
}
