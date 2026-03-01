<?php

namespace App\Mail;

use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $invitation;

    public function __construct(Invitation $invitation)
    {
        // On récupère l'invitation avec l'événement chargé
        $this->invitation = $invitation->load('event');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation exclusive : ' . $this->invitation->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.invitations.invite', 
        );
    }
}