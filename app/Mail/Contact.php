<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Contact extends Mailable
{
    use Queueable, SerializesModels;

    public $contact; // public pour Blade

    public function __construct(array $contact)
    {
        $this->contact = $contact; // tableau avec nom, email, message
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: config('mail.from.address'),
            subject: 'Nouveau message de contact',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.contact', // CECI DOIT ÊTRE UNE VUE EMAIL, PAS LE FORMULAIRE
        );
    }
}
