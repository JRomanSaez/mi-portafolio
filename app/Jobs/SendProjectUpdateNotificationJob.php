<?php

namespace App\Jobs;

use App\Enums\ProjectVisibility;
use App\Mail\ProjectUpdateMail;
use App\Models\Project;
use App\Services\ProjectSubscriptionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendProjectUpdateNotificationJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(private readonly int $projectId) {}

    /**
     * The unique ID prevents duplicate jobs for the same project.
     * If the project is updated multiple times within the delay window,
     * only the first queued job will be kept; subsequent dispatches are ignored.
     */
    public function uniqueId(): string
    {
        return "project-update-{$this->projectId}";
    }

    /**
     * Lock held for 2 hours (matching the dispatch delay).
     * The lock is released when the job starts processing.
     */
    public function uniqueFor(): int
    {
        return 7200;
    }

    public function handle(ProjectSubscriptionService $subscriptionService): void
    {
        $project = Project::find($this->projectId);

        // Si ya no es público (o no existe) no se avisa: el enlace llevaría a un 404.
        if (! $project || $project->visibility !== ProjectVisibility::Public->value) {
            Log::warning('SendProjectUpdateNotificationJob: project not found or not public', [
                'project_id' => $this->projectId,
            ]);
            return;
        }

        $subscribers = $subscriptionService->getSubscribersForProject($this->projectId);

        if (empty($subscribers)) {
            return;
        }

        foreach ($subscribers as $sub) {
            try {
                Mail::to($sub['email'])->send(
                    new ProjectUpdateMail($project, $sub['unsubscribe_token'])
                );
            } catch (\Throwable $e) {
                Log::error('SendProjectUpdateNotificationJob: failed to send email', [
                    'project_id' => $this->projectId,
                    'email'      => $sub['email'],
                    'error'      => $e->getMessage(),
                ]);
            }
        }
    }
}
