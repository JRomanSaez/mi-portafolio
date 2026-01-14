<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * GET /api/projects
     * Listado de proyectos
     */
    public function index(Request $request)
    {
        $visibility = $request->query('visibility', 'public');

        $projects = Project::query()
            ->where('visibility', $visibility)
            ->orderByDesc('updated_at')
            ->get([
                'id',
                'slug',
                'name',
                'tagline',
                'status',
                'progress',
                'project_image',
                'version',
                'visibility',
                'updated_at',
            ]);

        return response()->json($projects);
    }

    /**
     * GET /api/projects/{slug}
     * Detalle completo del proyecto (para la vista principal)
     */
    public function show(string $slug)
    {
        $project = \App\Models\Project::query()
            ->where('slug', $slug)
            ->firstOrFail();

        $project->load([
            'features' => fn($q) => $q
                ->orderByDesc('is_featured')
                ->orderBy('order')
                ->orderBy('id'),

            'milestones' => fn($q) => $q
                ->orderBy('order')
                ->orderBy('id'),

            'demos' => fn($q) => $q
                ->orderBy('order')
                ->orderBy('id'),

            'updateLogs' => fn($q) => $q
                ->orderByDesc('created_at')
                ->orderByDesc('id'),

            'openQuestions' => fn($q) => $q
                ->orderBy('order')
                ->orderBy('id'),

            'sections' => fn($q) => $q
                ->orderBy('order')
                ->orderBy('id'),
        ]);

        return response()->json([
            'project' => [
                'id' => $project->id,
                'slug' => $project->slug,
                'name' => $project->name,
                'tagline' => $project->tagline,
                'description' => $project->description,
                'status' => $project->status,
                'progress' => $project->progress,
                'project_image' => $project->project_image,
                'version' => $project->version,
                'visibility' => $project->visibility,
                'contributors' => $project->contributors,
                'created_at' => $project->created_at?->toISOString(),
                'updated_at' => $project->updated_at?->toISOString(),
            ],

            // Recursos principales
            'features' => $project->features,
            'milestones' => $project->milestones,
            'demos' => $project->demos,
            'update_logs' => $project->updateLogs,
            'open_questions' => $project->openQuestions,
            'sections' => $project->sections,

            // Derivados útiles
            'featured_features' => $project->features
                ->where('is_featured', true)
                ->values(),
        ]);
    }

    /**
     * GET /api/projects/{slug}/tab/{tab}
     * Devuelve solo una pestaña (optimización de payload)
     */
    public function tab(string $slug, string $tab)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        $tab = strtolower($tab);

        return match ($tab) {
            'overview' => $this->overviewTab($project),
            'features' => $this->featuresTab($project),
            'infra'    => $this->infraTab($project),
            'demos'    => $this->demosTab($project),
            'logs'     => $this->logsTab($project),
            'questions' => $this->questionsTab($project),
            default    => response()->json([
                'message' => 'Unknown tab'
            ], 400),
        };
    }

    /* =========================
     * Tabs privados (ordenados)
     * ========================= */

    protected function overviewTab(Project $project)
    {
        return response()->json([
            'project' => $project,
            'milestones' => $project->milestones()->orderBy('order')->get(),
            'featured_features' => $project->features()
                ->where('is_featured', true)
                ->orderBy('order')
                ->get(),
        ]);
    }

    protected function featuresTab(Project $project)
    {
        return response()->json([
            'features' => $project->features()
                ->orderByDesc('is_featured')
                ->orderBy('order')
                ->get(),
        ]);
    }

    protected function infraTab(Project $project)
    {
        return response()->json([
            'sections' => $project->sections()
                ->whereIn('key', ['infra', 'architecture'])
                ->orderBy('order')
                ->get(),
        ]);
    }

    protected function demosTab(Project $project)
    {
        return response()->json([
            'demos' => $project->demos()
                ->orderBy('order')
                ->get(),
        ]);
    }

    protected function logsTab(Project $project)
    {
        return response()->json([
            'update_logs' => $project->updateLogs()
                ->orderByDesc('created_at')
                ->get(),
        ]);
    }

    protected function questionsTab(Project $project)
    {
        return response()->json([
            'open_questions' => $project->openQuestions()
                ->orderBy('order')
                ->get(),
        ]);
    }
}
