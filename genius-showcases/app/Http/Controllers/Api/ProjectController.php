<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    /**
     * GET /api/projects
     * Listado de proyectos
     */
    public function index(Request $request)
    {
        $visibility = $request->query('visibility', 'public');

        $projects = Project::where('visibility', $visibility)
            ->orderByDesc('updated_at')
            ->get([
                'id',
                'slug',
                'name',
                'tagline',
                'description',
                'status',
                'project_image',
                'progress',
                'version',
                'visibility',
                'contributors',
                'created_at',
                'updated_at',
            ]);

        return response()->json($projects);
    }

    /**
     * GET /api/projects/{slug}
     * Payload completo del proyecto (para el editor / detalle)
     */
    public function show(string $slug)
    {
        try {
            $project = Project::query()
                ->where('slug', $slug)
                ->firstOrFail();

            $project->load([
                'features' => fn($q) => $q->orderByDesc('is_featured')->orderBy('order')->orderBy('id'),
                'milestones' => fn($q) => $q->orderBy('order')->orderBy('id'),
                'demos' => fn($q) => $q->orderBy('order')->orderBy('id'),
                'updateLogs' => fn($q) => $q->orderByDesc('created_at')->orderByDesc('id'),
                'openQuestions' => fn($q) => $q->orderBy('order')->orderBy('id'),
                'sections' => fn($q) => $q->orderBy('order')->orderBy('id'),
            ]);

            // ✅ graph (nodes/links) para el frontend
            $infraGraph = $project->infra?->graph ?? ['nodes' => [], 'links' => []];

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
                'features' => $project->features,
                'milestones' => $project->milestones,
                'demos' => $project->demos,
                'update_logs' => $project->updateLogs,
                'open_questions' => $project->openQuestions,
                'sections' => $project->sections,

                // ✅ Infra (tabla propia)
                'infra' => $infraGraph,

                'featured_features' => $project->features->where('is_featured', true)->values(),
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Project not found',
                'slug' => $slug,
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal server error',
            ], 500);
        }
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
            default    => response()->json(['message' => 'Unknown tab'], 400),
        };
    }

    /**
     * PUT /api/projects/{slug}
     * Actualizar un proyecto
     *
     * Espera payload tipo:
     * {
     *   project: {...},
     *   milestones: [...],
     *   demos: [...],
     *   infra: { nodes:[], links:[] }
     * }
     */
    public function update(Request $request, string $slug)
    {
        $data = $request->validate([
            'project' => 'required|array',
            'milestones' => 'array',
            'demos' => 'array',
            'infra' => 'array',
        ]);

        $project = Project::where('slug', $slug)->firstOrFail();

        // 1) Actualizar campos del proyecto
        $project->update($data['project']);

        // 2) Milestones / demos
        // ⚠️ OJO: sync() SOLO existe si la relación es belongsToMany.
        // Si milestones/demos son hasMany (lo típico), cambia esto por "delete + createMany" o un upsert.
        // Mantengo tu lógica, pero revisa tus relaciones.
        if (isset($data['milestones'])) {
            $project->milestones()->sync($data['milestones']);
        }

        if (isset($data['demos'])) {
            $project->demos()->sync($data['demos']);
        }

        // 3) Infra (✅ tabla propia 1:1 con JSON)
        if (isset($data['infra'])) {
            $project->infra()->updateOrCreate(
                ['project_id' => $project->id],
                ['graph' => $data['infra']]
            );
        }

        // 4) Recargar relaciones necesarias
        $project->load([
            'milestones',
            'demos',
            'infra',
        ]);

        $infraGraph = $project->infra?->graph ?? ['nodes' => [], 'links' => []];

        // 5) Payload consistente con el frontend
        return response()->json([
            'project' => $project,
            'milestones' => $project->milestones,
            'demos' => $project->demos,
            'infra' => $infraGraph,
        ]);
    }

    /**
     * POST /api/projects
     * Crear un proyecto
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'slug' => ['required', 'string', 'max:52', 'unique:projects,slug'],
            'status' => ['required', Rule::in(['planned', 'building', 'done'])],
            'visibility' => ['required', Rule::in(['private', 'public'])],

            'version' => ['nullable', 'string', 'max:50'],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],

            'project_image' => ['nullable', 'string'], // path o url
            'contributors' => ['nullable', 'array'],

            // ✅ opcional: permitir infra al crear
            'infra' => ['nullable', 'array'],
        ]);

        $project = Project::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'tagline' => $validated['tagline'] ?? null,
            'description' => $validated['description'] ?? null,

            'status' => $validated['status'],
            'visibility' => $validated['visibility'],

            'version' => $validated['version'] ?? '0.1.0',
            'progress' => $validated['progress'] ?? 0,

            'project_image' => $validated['project_image'] ?? null,
            'contributors' => $validated['contributors'] ?? [],
        ]);

        // Guardar objetos relacionados (si llegan)
        $project->features()->createMany($validated['features'] ?? []);
        $project->milestones()->createMany($validated['milestones'] ?? []);
        $project->demos()->createMany($validated['demos'] ?? []);
        $project->updateLogs()->createMany($validated['update_logs'] ?? []);
        $project->openQuestions()->createMany($validated['open_questions'] ?? []);
        $project->sections()->createMany($validated['sections'] ?? []);

        // ✅ Crear infra 1:1 si llega
        if (isset($validated['infra'])) {
            $project->infra()->create([
                'graph' => $validated['infra'],
            ]);
        }

        $project->load([
            'features',
            'milestones',
            'demos',
            'updateLogs',
            'openQuestions',
            'sections',
            'infra',
        ]);

        $infraGraph = $project->infra?->graph ?? ['nodes' => [], 'links' => []];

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
            'features' => $project->features,
            'milestones' => $project->milestones,
            'demos' => $project->demos,
            'update_logs' => $project->updateLogs,
            'open_questions' => $project->openQuestions,
            'sections' => $project->sections,
            'infra' => $infraGraph,
            'featured_features' => $project->features->where('is_featured', true)->values(),
        ], 201);
    }

    /**
     * POST /api/projects/{slug}/image
     */
    public function uploadImage(string $slug, Request $request): JsonResponse
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        // ✅ borrar imagen anterior si existía
        if ($project->project_image) {
            Storage::disk('public')->delete($project->project_image);
        }

        $file = $request->file('image');
        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("projects/{$slug}", $filename, 'public');

        // ✅ URL absoluta (evita problema Vite host)
        $url = url(Storage::disk('public')->url($path));

        $project->project_image = $path; // guardamos PATH
        $project->save();

        return response()->json([
            'path' => $path,
            'url' => $url,
        ]);
    }

    /**
     * DELETE /api/projects/{slug}/image
     */
    public function deleteImage(string $slug): JsonResponse
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        $path = $project->getRawOriginal('project_image');
        if ($path) {
            Storage::disk('public')->delete($path);
        }

        $project->project_image = null;
        $project->save();

        return response()->json(true);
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
        // ✅ Infra en tabla propia 1:1
        $project->load('infra');
        $infraGraph = $project->infra?->graph ?? ['nodes' => [], 'links' => []];

        return response()->json([
            'infra' => $infraGraph,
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

    protected function publicImageUrl(?string $path): ?string
    {
        return $path ? url(Storage::disk('public')->url($path)) : null;
    }
}
