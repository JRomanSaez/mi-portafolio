<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Requests\SubscribeToProjectRequest;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\ProjectSubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

/**
 * Seguir un proyecto público por correo: alta, confirmación desde el enlace y baja.
 */
class ProjectSubscriptionController extends Controller
{
    public function __construct(
        private readonly ProjectSubscriptionService $subscriptionService
    ) {}

    /**
     * POST /api/projects/{slug}/subscribe
     * Envía el correo de confirmación. Responde igual tanto si el email ya estaba suscrito como si no.
     */
    public function subscribe(SubscribeToProjectRequest $request, string $slug): JsonResponse
    {
        $project = Project::where('slug', $slug)->public()->firstOrFail();

        $this->subscriptionService->subscribe($project, $request->validated('email'));

        return response()->json(['pending_confirmation' => true], 202);
    }

    /**
     * GET /api/subscriptions/confirm/{token}
     * Enlace del correo: confirma y vuelve a la ficha con ?subscribed=1 para que la SPA lo avise.
     */
    public function confirm(string $token): RedirectResponse
    {
        $slug = $this->subscriptionService->confirm($token);

        return redirect($slug === null
            ? url('/?subscription_error=not_found')
            : url("/projects/{$slug}?subscribed=1"));
    }

    /**
     * GET /api/unsubscribe/{token}
     * Enlace del correo: borra la suscripción y vuelve a la ficha con ?unsubscribed=1.
     */
    public function unsubscribe(string $token): RedirectResponse
    {
        $slug = $this->subscriptionService->unsubscribe($token);

        return redirect($slug === null
            ? url('/?unsubscribe_error=not_found')
            : url("/projects/{$slug}?unsubscribed=1"));
    }
}
