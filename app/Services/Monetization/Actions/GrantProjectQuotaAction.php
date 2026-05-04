<?php

namespace App\Services\Monetization\Actions;

use App\Models\ProjectQuotaEvent;
use App\Models\User;
use App\Models\UserProjectQuota;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class GrantProjectQuotaAction
{
    public function __construct(
        private readonly EnsureUserProjectQuotaAction $ensureQuota,
    ) {}

    public function handle(
        User $user,
        int $quantity,
        string $type,
        ?string $source = null,
        ?string $reason = null,
        ?User $createdBy = null,
        array $metadata = [],
    ): UserProjectQuota {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Project quota quantity must be greater than zero.');
        }

        return DB::transaction(function () use ($user, $quantity, $type, $source, $reason, $createdBy, $metadata) {
            $this->ensureQuota->handle($user);
            $column = match ($type) {
                'manual_grant' => 'manual_bonus',
                'purchase' => 'purchased_bonus',
                'subscription' => 'subscription_bonus',
                default => throw new InvalidArgumentException("Unsupported quota event type [{$type}]."),
            };

            $quota = UserProjectQuota::where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $quota->increment($column, $quantity);
            $quota->refresh();

            ProjectQuotaEvent::create([
                'user_id' => $user->id,
                'created_by' => $createdBy?->id,
                'type' => $type,
                'source' => $source,
                'quantity' => $quantity,
                'reason' => $reason,
                'metadata' => $metadata,
            ]);

            return $quota;
        });
    }
}
