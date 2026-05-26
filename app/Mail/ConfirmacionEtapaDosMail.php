<?php

namespace App\Mail;

use App\Models\Proyecto;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class ConfirmacionEtapaDosMail extends Mailable
{
    use Queueable, SerializesModels;

    public $proyecto;

    /**
     * Recibimos el proyecto completo y cargamos la relación del socio de forma síncrona.
     */
    public function __construct(Proyecto $proyecto)
    {
        $this->proyecto = $proyecto;
        
        // Carga la relación para que los datos del socio estén disponibles en la vista
        $this->proyecto->loadMissing(['user']); 
    }

    /**
     * Definimos el sobre con el asunto teatral, replyTo y bcc para control técnico.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'ETAPA TÉCNICA TEATRAL COMPLETADA: ' . $this->proyecto->codigo_radicado . ' - ' . mb_strtoupper($this->proyecto->titulo),
            replyTo: [
                new Address('incentivos@actores.org.co', 'Incentivos Actores S.C.G.'),
            ],
            bcc: [
                new Address('sistemas@actores.org.co', 'Área de Tecnología'),
            ],
        );
    }

    /**
     * Apuntamos a la vista correspondiente.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.ConfirmacionEtapaDosMail',
        );
    }

    /**
     * Sin adjuntos físicos para agilizar el envío.
     */
    public function attachments(): array
    {
        return [];
    }
}