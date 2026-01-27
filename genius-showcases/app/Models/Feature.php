<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feature extends Model
{
    protected $fillable = [
        'project_id','title','description','status',
        'modules','example_url','impact','is_featured',
        // 'milestone_id',
    ];

    protected $casts = [
        'modules' => 'array',
        'is_featured' => 'boolean',
    ];

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
}
