<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacionAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $titulo,
        public string $mensaje,
        public string $modulo,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Notificación: ' . $this->titulo);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notificacion_admin');
    }
}