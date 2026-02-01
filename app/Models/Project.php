<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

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

    /** Accessors */
    public function getProjectImageAttribute($value)
    {
        return $value
            ? url(Storage::disk('public')->url($value))
            : null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
