<?php

namespace App\Mail;

use App\Models\QuestionReply;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Aviso al dueño del proyecto: alguien ha respondido a una de sus preguntas abiertas. Va por cola (3 intentos).
 */
class QuestionReplyMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(public readonly QuestionReply $reply) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Nueva respuesta en «{$this->reply->question->project->name}»");
    }

    public function content(): Content
    {
        $project = $this->reply->question->project;

        return new Content(
            view: 'emails.question-reply',
            with: [
                'project' => $project,
                'question' => $this->reply->question->question,
                'author' => $this->reply->user->name,
                'body' => $this->reply->body,
                'debateUrl' => url("/projects/{$project->slug}?tab=debate"),
            ],
        );
    }
}
