<?php

namespace App\Services\Monetization\Actions;

use App\Models\User;
use App\Services\Monetization\ProjectQuotaSnapshot;

class GetProjectQuotaAction
{
    public function __construct(
        private readonly EnsureUserProjectQuotaAction $ensureQuota,
    ) {}

    public function handle(User $user): ProjectQuotaSnapshot
    {
        $quota = $this->ensureQuota->handle($user);
        $used = $user->projects()->count();
        $limit = $quota->effectiveLimit();

        return new ProjectQuotaSnapshot(
            used: $used,
            limit: $limit,
            remaining: $limit === null ? null : max(0, $limit - $used),
        );
    }
}
