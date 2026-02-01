<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectInfra extends Model
{
    //
    protected $fillable = ['project_id', 'graph', 'meta'];

    protected $casts = [
        'graph' => 'array',
        'meta' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
