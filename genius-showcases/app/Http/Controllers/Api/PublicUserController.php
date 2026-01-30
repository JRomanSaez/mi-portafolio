<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;

class PublicUserController extends Controller
{

    //
    public function projects(string $username)
    {
        try {
            $user = User::where('username', $username)->firstOrFail();
            $projects = Project::query()
                ->where('user_id', $user->id)
                ->where('visibility', 'public')
                ->latest()
                ->get();

            // Cargar relaciones de los proyectos
            $projects->load(
                'features',
                'demos',
                'infra',
                'sections',
                'milestones',
                'updateLogs',
                'openQuestions'
            );


            return response()->json([
                'user' => [
                    'username' => $user->username,
                    'name' => $user->name,
                ],
                'projects' => $projects,
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
