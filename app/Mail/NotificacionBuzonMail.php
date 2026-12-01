<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificacionBuzonMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $destinatarioNombre;
    public string $remitenteNombre;
    public string $tipo;
    public string $titulo;
    public string $cuerpo;
    public string $urlDestino;

    public function __construct(
        string $destinatarioNombre,
        string $remitenteNombre,
        string $tipo,
        string $titulo,
        string $cuerpo,
        string $urlDestino
    ) {
        $this->destinatarioNombre = $destinatarioNombre;
        $this->remitenteNombre = $remitenteNombre;
        $this->tipo = $tipo;
        $this->titulo = $titulo;
        $this->cuerpo = $cuerpo;
        $this->urlDestino = $urlDestino;
    }

    public function envelope(): Envelope
    {
        $prefijo = $this->tipo === 'aviso' ? '[Nuevo Aviso]' : '[Nuevo Mensaje]';

        return new Envelope(
            subject: "{$prefijo} {$this->titulo} - SATA",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notificacion-buzon',
        );
    }
}