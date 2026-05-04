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
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

use Exception;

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
            ->withCount('views')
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
            ])
            ->map(fn ($p) => array_merge($p->toArray(), ['views_count' => $p->views_count]));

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

    public function update(Request $request, string $slug, UpdateProjectAction $action)
    {
        $requestId = (string) Str::uuid();

        try {
            $data = $request->validate([
                'id' => ['required', 'integer'],
                'slug' => ['required', 'string'],
                'milestones' => 'array',
                'demos' => 'array',
                'infra' => 'array',
                'features' => 'array',
            ]);
            $data = array_merge($data, $request->all());

            $project = Project::where('slug', $data['slug'])->firstOrFail();

            $project = $action->handle(
                $project,
                UpdateProjectData::fromArray($data)
            );

            return response()->json(['project' => $project]);
        } catch (\Throwable $e) {
            Log::error('ProjectController:update failed', [
                'request_id' => $requestId,
                'slug' => $slug,
                'user_id' => $request->user()?->id,
                'ip' => $request->ip(),
                'error_class' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'message' => 'Error al actualizar el proyecto',
                'error' => 'project_update_error',
                'request_id' => $requestId,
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
                'message' => 'Error de validacion',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error al crear el proyecto',
            ], 500);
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

        $project->project_image = $path; // guardamos PATH
        $project->save();

        return response()->json([
            'path' => $path,
            'url' => url('/api/storage/' . ltrim($path, '/')),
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
     * POST /api/projects/{slug}/demos/upload
     * Sube un archivo de demo (imagen o vídeo), lo guarda en storage/public y devuelve path (sin dominio).
     */
    public function uploadDemoFile(string $slug, Request $request): JsonResponse
    {
        Project::where('slug', $slug)->firstOrFail();

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,webm,ogg,mov',
                'max:102400',
            ],
        ]);

        $file = $request->file('file');
        $directory = "projects/{$slug}/demos";

        // Crear la carpeta con ruta absoluta (evita fallos en algunos servidores)
        $fullPath = Storage::disk('public')->path($directory);
        File::ensureDirectoryExists($fullPath, 0755);

        $path = $file->storeAs(
            $directory,
            Str::uuid()->toString() . '.' . $file->getClientOriginalExtension(),
            'public'
        );

        return response()->json([
            'path' => $path,
            'mime' => $file->getMimeType(),
        ]);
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
}
