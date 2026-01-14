<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Demo extends Model
{
    protected $fillable = [
        'project_id','type','title','url','description','status','order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
}
