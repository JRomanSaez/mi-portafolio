<?php

namespace App\Services\Monetization\Actions;

use App\Models\User;
use App\Models\UserProjectQuota;
use Illuminate\Validation\ValidationException;

class AssertUserCanCreateProjectAction
{
    public function __construct(
        private readonly EnsureUserProjectQuotaAction $ensureQuota,
    ) {}

    public function handle(User $user): void
    {
        $this->ensureQuota->handle($user);

        $quota = UserProjectQuota::where('user_id', $user->id)
            ->lockForUpdate()
            ->firstOrFail();

        $used = $user->projects()->count();
        $limit = $quota->effectiveLimit();

        if ($limit === null || $used < $limit) {
            return;
        }

        throw ValidationException::withMessages([
            'projects' => 'Has alcanzado el limite de proyectos disponibles para tu cuenta.',
        ]);
    }
}
