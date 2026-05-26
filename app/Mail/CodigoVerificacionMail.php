<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class CodigoVerificacionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $codigo;
    public $user;

    /**
     * Recibimos el código y el usuario desde el componente de forma síncrona.
     */
    public function __construct($codigo, $user)
    {
        $this->codigo = $codigo;
        $this->user = $user;
    }

    /**
     * Asunto del correo y configuración del remitente.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->codigo . ' es tu código de verificación - Incentivos Teatrales 2026',
            replyTo: [
                new Address('incentivos@actores.org.co', 'Incentivos Actores S.C.G.'),
            ],
        );
    }

    /**
     * Vista del correo.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.codigo-verificacion',
        );
    }

    /**
     * Sin adjuntos.
     */
    public function attachments(): array
    {
        return [];
    }
}