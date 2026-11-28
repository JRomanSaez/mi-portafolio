<?php

namespace App\Models;

use App\Enums\ProjectVisibility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'slug',
        'name',
        'tagline',
        'description',
        'status',
        'progress',
        'project_image',
        'version',
        'visibility',
        'contributors',
    ];

    protected $casts = [
        'contributors' => 'array',
        'progress' => 'integer',
    ];

    public function features(): HasMany
    {
        return $this->hasMany(Feature::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    public function demos(): HasMany
    {
        return $this->hasMany(Demo::class);
    }

    public function openQuestions(): HasMany
    {
        return $this->hasMany(OpenQuestion::class);
    }

    public function updateLogs(): HasMany
    {
        return $this->hasMany(UpdateLog::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(ProjectSection::class);
    }

    public function infra()
    {
        return $this->hasOne(ProjectInfra::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(ProjectView::class);
    }

    public function subscribers(): HasMany
    {
        return $this->hasMany(ProjectSubscriber::class);
    }

    /**
     * Solo los proyectos visibles para cualquier visitante.
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('visibility', ProjectVisibility::Public->value);
    }

    /** Accessors */
    public function getProjectImageAttribute($value)
    {
        if (empty($value)) {
            return null;
        }

        // Misma URL que demos: /api/storage/ para que Laravel sirva el archivo
        return url('/api/storage/'.ltrim($value, '/'));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
