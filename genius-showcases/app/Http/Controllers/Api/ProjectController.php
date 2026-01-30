<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Dto\ProjectResponse;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\Requests\CreateProjectRequest;
use App\Models\Project;
use App\Services\Projects\Actions\CheckProjectSlugAvailabilityAction;
use App\Services\Projects\Actions\CreateProjectAction;
use App\Services\Projects\Actions\UpdateProjectAction;
use App\Services\Projects\Dtos\UpdateProjectData;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use League\Config\Exception\ValidationException;

use function PHPSTORM_META\sql_injection_subst;

class ProjectController extends Controller
{
    /**
     * GET /api/projects
     * Listado de proyectos
     */
    public function index(Request $request)
    {
        $user = $request->user() ?? throw new Exception('User not found');
        $projects = Project::where('user_id', $user->id)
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
                'infra', // ✅ importante para que $project->infra esté disponible
                'features' => fn($q) => $q->orderByDesc('is_featured')->orderBy('id'),
                'milestones' => fn($q) => $q->orderBy('id'),
                'demos' => fn($q) => $q->orderBy('id'),
                'updateLogs' => fn($q) => $q->orderByDesc('created_at')->orderByDesc('id'),
                'openQuestions' => fn($q) => $q->orderBy('id'),
                'sections' => fn($q) => $q->orderBy('id'),
            ]);

            $projectData = ProjectResponse::from($project)->toArray();
            return response()->json(
                $projectData
            );
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Project not found',
                'error' => 'project_not_found',
                'slug' => $slug,
            ], 404);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Internal server error',
                'error' => 'internal_server_error',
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
     */
    public function update(Request $request, string $slug, UpdateProjectAction $action)
    {
        $data = $request->validate([
            'id' => ['required', 'integer'],
            'slug' => ['required', 'string'],
            'milestones' => 'array',
            'demos' => 'array',
            'infra' => 'array',
            'features' => 'array',
        ], [
            'id.required' => 'El ID del proyecto es requerido',
            'slug.required' => 'El slug del proyecto es requerido',
        ]);

        // TODO: Hacer la request para validar todos los datos obligatorios y agregar opcionales
        $data = array_merge($data, $request->all());

        //TODO: Controlar que el proyecto sea del propietario && sanitizar datos

        // Buscar proyecto
        $slug = $data['slug'];
        $project = Project::where('slug', $slug)->firstOrFail();

        try {
            // Actualizar proyecto
            $project = $action->handle($project, UpdateProjectData::fromArray($data));
            return response()->json([
                // Incluidos milestones, demos, infra y features
                'project' => $project,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar el proyecto: ' . $e->getMessage(),
                'error' => 'project_update_error',
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Error al actualizar el proyecto',
                'error' => 'project_update_error',
            ], 422);
        }
    }

    /**
     * POST /api/projects
     * Crear un proyecto
     */
    public function store(CreateProjectRequest $request, CreateProjectAction $action)
    {
        try {

            $user = $request->user() ?? throw new Exception('User not found');
            $project = $action->handle($request->validated(), $user->id);

            return response()->json(
                ProjectResponse::from($project)->toArray(),
                201
            );
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error de validación: ' . $e->getMessage(),
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al crear el proyecto',
            ]);
        }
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

    /**
     * Comprobar si el slug existe ya en un proyecto
     * @param string $slug
     * @return bool
     */
    public function slugExists(Request $request, string $slug, CheckProjectSlugAvailabilityAction $action): JsonResponse
    {
        // ✅ Comprobar inyección SQL
        $request->validate([
            'ignore_id' => ['nullable', 'integer'],
        ]);

        // opcional: normalizar slug
        $slug = strtolower(trim($slug));

        $available = $action->handle($slug, $request->integer('ignore_id'));

        return response()->json([
            'available' => $available,
        ]);
    }

    /**
     * Eliminar proyecto y todas sus relaciones
     * @param Request $request
     * @param string $slug
     */
    public function destroy(string $slug)
    {
        try {
            //TODO: Controlar que el proyecto a eliminar sea del usuario
            $project = Project::where('slug', $slug)->firstOrFail(); //$request->input('slug')
            $project->delete();

            return response()->json(
                [
                    'message' => 'Proyecto eliminado correctamente',
                    'success' => true
                ],
                200
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Proyecto no encontrado',
                'success' => false,
                'error' => 'project_not_found',
            ], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Error al eliminar el proyecto',
                'success' => false,
                'error' => 'project_delete_error',
            ], 404);
        }
    }
    /* =========================
     * Tabs privados (ordenados)
     * ========================= */

    protected function overviewTab(Project $project)
    {
        return response()->json([
            'project' => $project,
            'milestones' => $project->milestones()->get(),
            'featured_features' => $project->features()
                ->where('is_featured', true)
                ->get(),
        ]);
    }

    protected function featuresTab(Project $project)
    {
        return response()->json([
            'features' => $project->features()
                ->orderByDesc('is_featured')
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
                ->get(),
        ]);
    }

    protected function publicImageUrl(?string $path): ?string
    {
        return $path ? url(Storage::disk('public')->url($path)) : null;
    }
}
