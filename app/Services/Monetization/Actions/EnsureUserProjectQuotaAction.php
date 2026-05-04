<?php

namespace App\Services\Monetization\Actions;

use App\Models\User;
use App\Models\UserProjectQuota;

class EnsureUserProjectQuotaAction
{
    public function handle(User $user): UserProjectQuota
    {
        return UserProjectQuota::firstOrCreate(
            ['user_id' => $user->id],
            ['base_limit' => config('monetization.projects.default_limit')]
        );
    }
}
