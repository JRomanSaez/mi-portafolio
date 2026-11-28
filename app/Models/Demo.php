<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Demo de un proyecto: imagen o vídeo subido, o enlace externo; en borrador solo la ve su dueño.
 */
class Demo extends Model
{
    public const PUBLISHED = 'published';

    protected $fillable = [
        'project_id', 'feature_id', 'type', 'title', 'url', 'description', 'status', 'file_path', 'mime',
    ];

    protected $appends = ['file_url'];

    public function getFileUrlAttribute(): ?string
    {
        if (empty($this->file_path)) {
            return null;
        }
        // Usar /api/storage/ para que Laravel sirva el archivo (evita symlink/SPA en Windows)
        return url('/api/storage/' . ltrim($this->file_path, '/'));
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** Funcionalidad que ilustra (opcional). */
    public function feature(): BelongsTo
    {
        return $this->belongsTo(Feature::class);
    }
}
