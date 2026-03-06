<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\Projects\Actions\RecordProjectViewAction;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectViewController extends Controller
{
    /**
     * POST /api/projects/{slug}/view
     *
     * Records a unique view for the project identified by {slug}.
     * The session token is read from the X-Session-Token header,
     * hashed server-side, and stored once per (project, token) pair.
     */
    public function record(
        Request $request,
        string $slug,
        RecordProjectViewAction $action
    ): JsonResponse {
        $sessionToken = $request->header('X-Session-Token');

        if (empty($sessionToken)) {
            return response()->json(['error' => 'missing_session_token'], 422);
        }

        try {
            $project = Project::where('slug', $slug)
                ->where('visibility', 'public')
                ->firstOrFail();

            $action->handle($project, $sessionToken);

            return response()->json(['recorded' => true]);
        } catch (ModelNotFoundException) {
            return response()->json(['error' => 'project_not_found'], 404);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['error' => 'server_error'], 500);
        }
    }
}
