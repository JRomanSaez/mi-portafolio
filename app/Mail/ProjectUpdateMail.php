<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Project $project,
        public readonly string $unsubscribeToken,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Actualizacion en \"{$this->project->name}\"",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project-update',
            with: [
                'projectUrl'     => url("/projects/{$this->project->slug}"),
                'unsubscribeUrl' => url("/api/unsubscribe/{$this->unsubscribeToken}"),
            ],
        );
    }
}
