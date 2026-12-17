<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Correo con el enlace para poner una contraseña nueva (ver App\Services\RecuperacionPassword). */
class RecuperarPassword extends Mailable
{
    public function __construct(public string $enlace, public int $minutos)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'ay_cer: Cambiar tu contraseña');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.recuperar_password');
    }
}
