<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PublicUserController extends Controller
{
    /**
     * GET /api/public/users/{username}/projects
     * Proyectos públicos de un usuario para el perfil público.
     */
    public function projects(string $username)
    {
        try {
            $user = User::where('username', $username)->firstOrFail();

            $projects = Project::query()
                ->where('user_id', $user->id)
                ->where('visibility', 'public')
                ->orderByDesc('updated_at')
                ->get();

            $projects->load([
                'features',
                'demos',
                'infra',
                'sections',
                'milestones',
                'updateLogs',
                'openQuestions',
            ]);

            return response()->json([
                'user' => [
                    'username' => $user->username,
                    'name' => $user->name,
                ],
                'projects' => $projects,
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Usuario no encontrado',
                'error' => 'user_not_found',
            ], 404);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'message' => 'Error al cargar el perfil',
                'error' => 'server_error',
            ], 500);
        }
    }
}
