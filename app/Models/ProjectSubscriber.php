<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectSubscriber extends Model
{
    protected $fillable = [
        'project_id',
        'email',
        'unsubscribe_token',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
