<?php

namespace App\Mail;

use App\Models\Guest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminRegistrationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Guest $guest
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle inscription : ' . $this->guest->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.admin.notification', // On va créer cette vue
        );
    }
}