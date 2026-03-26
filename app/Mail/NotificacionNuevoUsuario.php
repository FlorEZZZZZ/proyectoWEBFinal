<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacionNuevoUsuario extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $nombre,
        public string $email,
        public string $password,
        public string $rol,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Nuevo usuario creado en el sistema');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notificacion_nuevo_usuario');
    }
}