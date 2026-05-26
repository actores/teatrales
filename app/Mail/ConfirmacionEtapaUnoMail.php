<?php

namespace App\Mail;

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class ConfirmacionEtapaUnoMail extends Mailable 
{
    use Queueable, SerializesModels;

    public $proyecto;
    public $socio;

    public function __construct(Proyecto $proyecto, User $socio)
    {
        $this->proyecto = $proyecto;
        $this->socio = $socio;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Inscripción Exitosa: ' . $this->proyecto->codigo_radicado . ' - Incentivos Teatrales (Actores S.C.G.)',
            replyTo: [
                new Address('nhernandez@actores.org.co', 'Incentivos Actores S.C.G.'),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ConfirmacionEtapaUnoMail',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}