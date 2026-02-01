<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectSection extends Model
{
    protected $fillable = [
        'project_id','key','title','format','content','order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
}
