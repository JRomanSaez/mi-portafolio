<?php

namespace App\Models;

use App\Enums\QuestionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Pregunta del proyecto que el dueño deja abierta al debate; al resolverla puede elegir una respuesta.
 */
class OpenQuestion extends Model
{
    protected $fillable = [
        'project_id', 'question', 'context', 'status', 'order', 'resolved_reply_id', 'resolved_at',
    ];

    protected $casts = [
        'order' => 'integer',
        'resolved_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(QuestionReply::class)->orderBy('created_at');
    }

    public function resolvedReply(): BelongsTo
    {
        return $this->belongsTo(QuestionReply::class, 'resolved_reply_id');
    }

    public function isOpen(): bool
    {
        return $this->status !== QuestionStatus::Resolved->value;
    }
}
