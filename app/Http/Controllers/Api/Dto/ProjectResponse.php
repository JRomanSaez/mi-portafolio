<?php

namespace App\Http\Controllers\Api\Dto;

use App\Models\Project;

class ProjectResponse
{
    public function __construct(private Project $project) {}

    public static function from(Project $project): self
    {
        return new self($project);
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
            'demos' => $p->demos,
            'update_logs' => $p->updateLogs,
            'open_questions' => $p->openQuestions,
            'sections' => $p->sections,
            'infra' => $infraGraph,
        ];
    }
}
