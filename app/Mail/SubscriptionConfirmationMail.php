<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Correo con el enlace para confirmar que se quiere seguir un proyecto. Va por cola para reintentarse
 * si el SMTP falla y no hacer esperar al visitante.
 */
class SubscriptionConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        public readonly Project $project,
        public readonly string $token,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Confirma que quieres seguir \"{$this->project->name}\"");
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.subscription-confirm',
            with: ['confirmUrl' => url("/api/subscriptions/confirm/{$this->token}")],
        );
    }
}
