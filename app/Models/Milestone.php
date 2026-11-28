<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Milestone extends Model
{
    protected $fillable = [
        'project_id','title','description','status','target_date','order',
    ];

    protected $casts = [
        'target_date' => 'date:Y-m-d',
        'order' => 'integer',
    ];

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
}
