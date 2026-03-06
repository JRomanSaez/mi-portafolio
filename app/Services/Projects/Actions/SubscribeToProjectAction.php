<?php

namespace App\Services\Projects\Actions;

use App\Models\Project;
use App\Models\ProjectSubscriber;
use Illuminate\Support\Str;

class SubscribeToProjectAction
{
    /**
     * Subscribes an email to a project.
     * If the email is already subscribed, returns the existing subscriber silently.
     * Generates a unique unsubscribe token (UUID) for each new subscription.
     */
    public function handle(Project $project, string $email): ProjectSubscriber
    {
        return ProjectSubscriber::firstOrCreate(
            [
                'project_id' => $project->id,
                'email'      => strtolower(trim($email)),
            ],
            [
                'unsubscribe_token' => Str::uuid()->toString(),
            ]
        );
    }
}
