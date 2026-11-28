<?php

namespace App\Repositories\Eloquent;

use App\Domain\ProjectSubscriberEntity;
use App\Models\ProjectSubscriber as ProjectSubscriberModel;
use App\Repositories\ProjectSubscriberRepositoryInterface;

/**
 * Implementación Eloquent del repositorio de suscriptores.
 */
class EloquentProjectSubscriberRepository implements ProjectSubscriberRepositoryInterface
{
    public function findOrCreate(int $projectId, string $email, string $newToken): ProjectSubscriberEntity
    {
        $model = ProjectSubscriberModel::firstOrCreate(
            ['project_id' => $projectId, 'email' => strtolower(trim($email))],
            ['unsubscribe_token' => $newToken],
        );

        return $this->toEntity($model);
    }

    public function markConfirmationSent(int $subscriberId): void
    {
        ProjectSubscriberModel::whereKey($subscriberId)->update(['confirmation_sent_at' => now()]);
    }

    public function confirmByToken(string $token): ?string
    {
        $model = ProjectSubscriberModel::with('project')->where('unsubscribe_token', $token)->first();
        if (! $model) {
            return null;
        }

        $model->confirmed_at ??= now();
        $model->save();

        return $model->project?->slug;
    }

    public function deleteByToken(string $token): ?string
    {
        $model = ProjectSubscriberModel::with('project')->where('unsubscribe_token', $token)->first();
        if (! $model) {
            return null;
        }

        $slug = $model->project?->slug;
        $model->delete();

        return $slug;
    }

    public function findConfirmedByProjectId(int $projectId): array
    {
        return ProjectSubscriberModel::where('project_id', $projectId)
            ->confirmed()
            ->get()
            ->map(fn (ProjectSubscriberModel $m) => $this->toEntity($m))
            ->all();
    }

    private function toEntity(ProjectSubscriberModel $model): ProjectSubscriberEntity
    {
        return new ProjectSubscriberEntity(
            id: $model->id,
            projectId: $model->project_id,
            email: $model->email,
            unsubscribeToken: $model->unsubscribe_token,
            confirmedAt: $model->confirmed_at?->toDateTime(),
            confirmationSentAt: $model->confirmation_sent_at?->toDateTime(),
        );
    }
}
