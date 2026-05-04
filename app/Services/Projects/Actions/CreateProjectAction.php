<?php

// app/Services/Actions/Projects/CheckProjectSlugAvailabilityAction.php
namespace App\Services\Projects\Actions;

use App\Models\Project;
use App\Models\User;
use App\Services\Monetization\Actions\AssertUserCanCreateProjectAction;
use Exception;
use Illuminate\Support\Facades\DB;

class CreateProjectAction
{
    public function __construct(
        private readonly AssertUserCanCreateProjectAction $assertUserCanCreateProject,
    ) {}

    public function handle(array $data, int $userId): Project
    {
        return DB::transaction(function () use ($data, $userId) {
            $user = User::findOrFail($userId);
            $this->assertUserCanCreateProject->handle($user);

            $project = Project::create([
                'name' => $data['name'],
                'user_id' => $userId,
                'slug' => $data['slug'],
                'tagline' => $data['tagline'] ?? null,
                'description' => $data['description'] ?? null,

                'status' => $data['status'],
                'visibility' => $data['visibility'],

                'version' => $data['version'] ?? '0.1.0',
                'progress' => $data['progress'] ?? 0,

                'project_image' => $data['project_image'] ?? null,
                'contributors' => $data['contributors'] ?? [],
            ]);

            // Relacionados (si llegan)
            $project->features()->createMany($data['features'] ?? []);
            $project->milestones()->createMany($data['milestones'] ?? []);
            $project->demos()->createMany($data['demos'] ?? []);
            $project->updateLogs()->createMany($data['update_logs'] ?? []);
            $project->openQuestions()->createMany($data['open_questions'] ?? []);
            $project->sections()->createMany($data['sections'] ?? []);

            // Infra 1:1 (si llega)
            if (isset($data['infra'])) {
                $project->infra()->create([
                    'graph' => $data['infra'],
                ]);
            }

            return $project;
        });
    }
}
