<?php

namespace App\Http\Controllers\Api\Dto;

use App\Models\Demo;
use App\Models\OpenQuestion;
use App\Models\Project;
use App\Models\User;

class ProjectResponse
{
    public function __construct(private Project $project, private ?User $viewer = null) {}

    /**
     * @param  User|null  $viewer  quien mira la ficha: decide los permisos que se devuelven (dueño, responder).
     */
    public static function from(Project $project, ?User $viewer = null): self
    {
        return new self($project, $viewer);
    }

    public function toArray(): array
    {
        $p = $this->project;

        // ✅ si no están cargadas, las carga (sin romper orden si ya venían cargadas)
        $p->loadMissing([
            'infra',
            'features',
            'milestones',
            'demos',
            'updateLogs',
            'openQuestions',
            'sections',
        ]);

        $infraGraph = $p->infra?->graph ?? ['nodes' => [], 'links' => []];

        return [
            // attributes
            'id' => $p->id,
            'slug' => $p->slug,
            'name' => $p->name,
            'tagline' => $p->tagline,
            'description' => $p->description,
            'status' => $p->status,
            'progress' => $p->progress,
            'project_image' => $p->project_image,
            'version' => $p->version,
            'visibility' => $p->visibility,
            'contributors' => $p->contributors,
            'views_count' => $p->views()->count(),
            'created_at' => $p->created_at?->toISOString(),
            'updated_at' => $p->updated_at?->toISOString(),
            // relationships
            'features' => $p->features,
            'milestones' => $p->milestones,
            // Los borradores solo los ve el dueño.
            'demos' => $this->isOwner() ? $p->demos : $p->demos->where('status', Demo::PUBLISHED)->values(),
            'update_logs' => $p->updateLogs,
            'open_questions' => $p->openQuestions
                ->map(fn (OpenQuestion $q) => QuestionResponse::from($q->setRelation('project', $p), $this->viewer)->toArray())
                ->values()->all(),
            'viewer' => [
                'is_owner' => $this->isOwner(),
                'can_reply' => $this->viewer !== null,
            ],
            'sections' => $p->sections,
            'infra' => $infraGraph,
        ];
    }

    private function isOwner(): bool
    {
        return $this->viewer !== null && $this->project->user_id === $this->viewer->id;
    }
}
