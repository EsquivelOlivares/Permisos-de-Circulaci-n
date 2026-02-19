<?php

namespace App\Mail;

use App\Models\Permiso;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PermisoEmitido extends Mailable
{
    use Queueable, SerializesModels;

    public $permiso;
    public $usuario;

    public function __construct(Permiso $permiso, $usuario)
    {
        $this->permiso = $permiso;
        $this->usuario = $usuario;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Permiso de Circulación Emitido - Folio ' . $this->permiso->folio,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.permiso-emitido',
        );
    }
}