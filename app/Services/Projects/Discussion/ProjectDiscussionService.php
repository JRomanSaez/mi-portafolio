<?php

namespace App\Services\Projects\Discussion;

use App\Enums\QuestionStatus;
use App\Exceptions\QuestionClosedException;
use App\Mail\QuestionReplyMail;
use App\Models\OpenQuestion;
use App\Models\QuestionReply;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Debate de las preguntas abiertas de un proyecto: responder, resolver, reabrir y moderar respuestas.
 * La autorización (quién puede) la hacen las políticas en el controlador; aquí, las reglas del debate.
 */
class ProjectDiscussionService
{
    /**
     * Añade una respuesta y avisa por correo al dueño (salvo que responda él mismo).
     *
     * @throws QuestionClosedException si la pregunta ya está resuelta.
     */
    public function reply(OpenQuestion $question, User $author, string $body): QuestionReply
    {
        if (! $question->isOpen()) {
            throw new QuestionClosedException;
        }

        $reply = $question->replies()->create(['user_id' => $author->id, 'body' => trim($body)]);

        $owner = $question->project->user;
        if ($owner && $owner->id !== $author->id) {
            Mail::to($owner->email)->queue(new QuestionReplyMail($reply));
        }

        return $reply;
    }

    /**
     * Da la pregunta por resuelta, opcionalmente con la respuesta que la resuelve (debe ser de esa pregunta).
     */
    public function resolve(OpenQuestion $question, ?QuestionReply $answer, User $by): OpenQuestion
    {
        $question->update([
            'status' => QuestionStatus::Resolved->value,
            'resolved_reply_id' => $answer?->id,
            'resolved_at' => now(),
        ]);
        $this->audit('resolve', $question, $by, ['reply_id' => $answer?->id]);

        return $question;
    }

    /**
     * Vuelve a abrir una pregunta resuelta para que admita respuestas.
     */
    public function reopen(OpenQuestion $question, User $by): OpenQuestion
    {
        $question->update(['status' => QuestionStatus::Open->value, 'resolved_reply_id' => null, 'resolved_at' => null]);
        $this->audit('reopen', $question, $by);

        return $question;
    }

    /**
     * Borra una respuesta. Si era la que resolvía la pregunta, la pregunta sigue resuelta pero sin respuesta elegida.
     */
    public function deleteReply(QuestionReply $reply, User $by): void
    {
        DB::transaction(fn () => $reply->delete());
        $this->audit('delete_reply', $reply->question, $by, [
            'reply_id' => $reply->id,
            'reply_author_id' => $reply->user_id,
        ]);
    }

    /**
     * Rastro en el log de quién cambia el debate y qué hizo (resolver, reabrir, borrar respuestas).
     *
     * @param  array<string, mixed>  $extra
     */
    private function audit(string $action, OpenQuestion $question, User $by, array $extra = []): void
    {
        Log::info("Debate:{$action}", [
            'project_id' => $question->project_id,
            'question_id' => $question->id,
            'by_user_id' => $by->id,
        ] + $extra);
    }
}
