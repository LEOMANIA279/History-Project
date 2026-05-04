<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $userEmail;
    public $userSubject;
    public $userMessage;

    public function __construct($name, $email, $subject, $message)
    {
        $this->userName = $name;
        $this->userEmail = $email;
        $this->userSubject = $subject;
        $this->userMessage = $message;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Xác nhận tiếp nhận thông tin - History Project',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-confirmation',
        );
    }
}
