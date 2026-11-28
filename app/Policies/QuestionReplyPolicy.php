<?php

namespace App\Policies;

use App\Models\QuestionReply;
use App\Models\User;

/**
 * Una respuesta la puede borrar quien la escribió o el dueño del proyecto (moderación).
 */
class QuestionReplyPolicy
{
    public function delete(User $user, QuestionReply $reply): bool
    {
        return $reply->user_id === $user->id
            || $reply->question->project->user_id === $user->id;
    }
}
