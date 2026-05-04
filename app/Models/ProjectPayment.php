<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectPayment extends Model
{
    protected $fillable = [
        'user_id',
        'provider',
        'provider_payment_id',
        'status',
        'type',
        'product_code',
        'project_slots',
        'amount_cents',
        'currency',
        'metadata',
        'paid_at',
    ];

    protected $casts = [
        'project_slots' => 'integer',
        'amount_cents' => 'integer',
        'metadata' => 'array',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
