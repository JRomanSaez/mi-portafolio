<?php

namespace App\Http\Controllers\Api\Dto;

use App\Models\OpenQuestion;
use App\Models\QuestionReply;
use App\Models\User;

/**
 * Pregunta del debate tal como la pinta la SPA: sus respuestas (autor por nombre y usuario, nunca el correo)
 * y qué puede hacer quien la mira.
 */
class QuestionResponse
{
    public function __construct(private OpenQuestion $question, private ?User $viewer) {}

    public static function from(OpenQuestion $question, ?User $viewer): self
    {
        return new self($question, $viewer);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $q = $this->question->loadMissing(['replies.user:id,name,username', 'project:id,user_id']);
        $isOwner = $this->viewer !== null && $q->project->user_id === $this->viewer->id;

        return [
            'id' => $q->id,
            'question' => $q->question,
            'context' => $q->context,
            'status' => $q->status,
            'order' => $q->order,
            'resolved_reply_id' => $q->resolved_reply_id,
            'resolved_at' => $q->resolved_at?->toISOString(),
            'created_at' => $q->created_at?->toISOString(),
            'replies' => $q->replies->map(fn (QuestionReply $r) => [
                'id' => $r->id,
                'body' => $r->body,
                'created_at' => $r->created_at?->toISOString(),
                'author' => ['name' => $r->user?->name, 'username' => $r->user?->username],
                'can_delete' => $this->viewer !== null && ($isOwner || $r->user_id === $this->viewer->id),
            ])->values()->all(),
        ];
    }
}
