<?php

namespace App\Mail;

use App\Models\Proyecto;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class InternoEtapaDosMail extends Mailable
{
    use Queueable, SerializesModels;

    public $proyecto;

    /**
     * Recibimos el proyecto y cargamos sus relaciones de forma síncrona.
     */
    public function __construct(Proyecto $proyecto)
    {
        $this->proyecto = $proyecto;
        
        // Carga segura de relaciones indispensables para la vista de auditoría
        $this->proyecto->loadMissing(['documentos', 'elenco', 'user']); 
    }

    /**
     * Configuramos el sobre del correo para la auditoría de teatro.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'AUDITORÍA TEATRAL - ETAPA 2 [' . $this->proyecto->codigo_radicado . '] - ' . mb_strtoupper($this->proyecto->titulo),
            replyTo: [
                new Address('nhernandez@actores.org.co', 'Incentivos Actores S.C.G.'),
            ],
            bcc: [
                new Address('sistemas@actores.org.co', 'Área de Tecnología'),
            ],
        );
    }

    /**
     * Define la vista del correo.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.InternoEtapaDosMail',
        );
    }

    /**
     * Sin adjuntos físicos para evitar saturación en el servidor de correo.
     */
    public function attachments(): array
    {
        return [];
    }
}