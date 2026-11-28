<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Respuesta de un usuario a una pregunta abierta de un proyecto.
 */
class QuestionReply extends Model
{
    protected $fillable = ['open_question_id', 'user_id', 'body'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(OpenQuestion::class, 'open_question_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
