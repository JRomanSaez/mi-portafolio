<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpenQuestion extends Model
{
    protected $fillable = [
        'project_id','question','context','status','order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
}
