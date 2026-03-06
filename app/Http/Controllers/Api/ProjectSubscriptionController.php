<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\ProjectSubscriptionService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectSubscriptionController extends Controller
{
    public function __construct(
        private readonly ProjectSubscriptionService $subscriptionService
    ) {}

    /**
     * POST /api/projects/{slug}/subscribe
     *
     * Subscribes an email address to project update notifications.
     * Idempotent: re-subscribing with the same email returns 200 silently.
     */
    public function subscribe(Request $request, string $slug): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        try {
            $project = Project::where('slug', $slug)
                ->where('visibility', 'public')
                ->firstOrFail();

            $this->subscriptionService->subscribe($project->id, $request->input('email'));

            return response()->json(['subscribed' => true]);
        } catch (ModelNotFoundException) {
            return response()->json(['error' => 'project_not_found'], 404);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['error' => 'server_error'], 500);
        }
    }

    /**
     * GET /api/unsubscribe/{token}
     *
     * Removes the subscriber matching the given token and redirects
     * to the SPA project page with ?unsubscribed=1 so the frontend
     * can show a confirmation toast.
     */
    public function unsubscribe(string $token): RedirectResponse
    {
        try {
            $projectSlug = $this->subscriptionService->unsubscribe($token);

            if ($projectSlug === null) {
                return redirect(url('/?unsubscribe_error=not_found'));
            }

            return redirect(url("/projects/{$projectSlug}?unsubscribed=1"));
        } catch (\Throwable $e) {
            report($e);

            return redirect(url('/?unsubscribe_error=server_error'));
        }
    }
}
