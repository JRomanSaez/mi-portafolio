<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Email que sigue un proyecto. Hasta que no pulsa el enlace de confirmación (confirmed_at) no recibe avisos.
 */
class ProjectSubscriber extends Model
{
    use Prunable;

    /** Días que se guarda una suscripción sin confirmar antes de borrarla. */
    public const UNCONFIRMED_TTL_DAYS = 7;

    protected $fillable = [
        'project_id',
        'email',
        'unsubscribe_token',
        'confirmed_at',
        'confirmation_sent_at',
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
        'confirmation_sent_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Solo las suscripciones confirmadas por su dueño.
     */
    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->whereNotNull('confirmed_at');
    }

    /**
     * Altas sin confirmar caducadas (las borra model:prune).
     */
    public function prunable(): Builder
    {
        return static::whereNull('confirmed_at')
            ->where('created_at', '<', now()->subDays(self::UNCONFIRMED_TTL_DAYS));
    }
}
