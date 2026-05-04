<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProjectQuota extends Model
{
    protected $fillable = [
        'user_id',
        'base_limit',
        'manual_bonus',
        'purchased_bonus',
        'subscription_bonus',
        'unlimited_until',
        'notes',
    ];

    protected $casts = [
        'base_limit' => 'integer',
        'manual_bonus' => 'integer',
        'purchased_bonus' => 'integer',
        'subscription_bonus' => 'integer',
        'unlimited_until' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function effectiveLimit(): ?int
    {
        if ($this->unlimited_until !== null && $this->unlimited_until->isFuture()) {
            return null;
        }

        return $this->base_limit
            + $this->manual_bonus
            + $this->purchased_bonus
            + $this->subscription_bonus;
    }
}
