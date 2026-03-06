<?php

namespace App\Repositories\Eloquent;

use App\Domain\ProjectSubscriberEntity;
use App\Models\ProjectSubscriber as ProjectSubscriberModel;
use App\Repositories\ProjectSubscriberRepositoryInterface;
use Illuminate\Support\Str;

class EloquentProjectSubscriberRepository implements ProjectSubscriberRepositoryInterface
{
    public function findByToken(string $token): ?ProjectSubscriberEntity
    {
        $model = ProjectSubscriberModel::where('unsubscribe_token', $token)->first();

        return $model ? $this->toEntity($model) : null;
    }

    public function findByProjectAndEmail(int $projectId, string $email): ?ProjectSubscriberEntity
    {
        $normalized = strtolower(trim($email));
        $model = ProjectSubscriberModel::where('project_id', $projectId)
            ->where('email', $normalized)
            ->first();

        return $model ? $this->toEntity($model) : null;
    }

    public function findOrCreate(int $projectId, string $email, string $newToken): ProjectSubscriberEntity
    {
        $normalized = strtolower(trim($email));
        $model = ProjectSubscriberModel::firstOrCreate(
            [
                'project_id' => $projectId,
                'email'      => $normalized,
            ],
            [
                'unsubscribe_token' => $newToken,
            ]
        );

        return $this->toEntity($model);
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

    public function getProjectSlugByToken(string $token): ?string
    {
        $model = ProjectSubscriberModel::with('project')->where('unsubscribe_token', $token)->first();

        return $model?->project?->slug;
    }

    /**
     * @return ProjectSubscriberEntity[]
     */
    public function findAllByProjectId(int $projectId): array
    {
        $models = ProjectSubscriberModel::where('project_id', $projectId)->get();

        return $models->map(fn ($m) => $this->toEntity($m))->all();
    }

    private function toEntity(ProjectSubscriberModel $model): ProjectSubscriberEntity
    {
        return new ProjectSubscriberEntity(
            id: $model->id,
            projectId: $model->project_id,
            email: $model->email,
            unsubscribeToken: $model->unsubscribe_token,
            createdAt: $model->created_at?->toDateTime(),
            updatedAt: $model->updated_at?->toDateTime(),
        );
    }
}
