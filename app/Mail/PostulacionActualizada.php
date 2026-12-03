<?php

namespace App\Mail;

use App\Models\Postulacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PostulacionActualizada extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Postulacion $postulacion, public string $estado) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Tu postulacion fue '.$this->estado);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.postulacion');
    }
}
