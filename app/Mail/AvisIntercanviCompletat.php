<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Descriu el correu: envelope() fixa l’assumpte i content() tria la vista Blade.
 * La propietat pública titolServei queda disponible en la plantilla.
 */
class AvisIntercanviCompletat extends Mailable
{
    public function __construct(public readonly string $titolServei) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Intercanvi completat'));
    }

    public function content(): Content
    {
        return new Content(view: 'mail.intercanvi-completat');
    }
}
