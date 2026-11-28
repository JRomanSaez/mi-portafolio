<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Dto\QuestionResponse;
use App\Http\Controllers\Api\Requests\ReplyToQuestionRequest;
use App\Http\Controllers\Api\Requests\ResolveQuestionRequest;
use App\Http\Controllers\Controller;
use App\Models\OpenQuestion;
use App\Models\Project;
use App\Services\Projects\Discussion\ProjectDiscussionService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Debate de las preguntas abiertas: responder (quien vea el proyecto) y resolver, reabrir o moderar (el dueño).
 * Cada acción devuelve la pregunta actualizada para que la SPA la repinte.
 */
class ProjectDiscussionController extends Controller
{
    public function __construct(private readonly ProjectDiscussionService $discussion) {}

    /** POST /api/projects/{slug}/questions/{question}/replies */
    public function reply(ReplyToQuestionRequest $request, string $slug, int $question): JsonResponse
    {
        $q = $this->findQuestion($request, $slug, $question, 'view');
        $this->discussion->reply($q, $request->user(), $request->validated('body'));

        return $this->respond($request, $q, 201);
    }

    /** DELETE /api/projects/{slug}/questions/{question}/replies/{reply} */
    public function deleteReply(Request $request, string $slug, int $question, int $reply): JsonResponse
    {
        $q = $this->findQuestion($request, $slug, $question, 'view');
        $r = $q->replies()->findOrFail($reply);
        Gate::authorize('delete', $r);
        $this->discussion->deleteReply($r, $request->user());

        return $this->respond($request, $q);
    }

    /** POST /api/projects/{slug}/questions/{question}/resolve */
    public function resolve(ResolveQuestionRequest $request, string $slug, int $question): JsonResponse
    {
        $q = $this->findQuestion($request, $slug, $question, 'update');
        // La respuesta elegida tiene que ser de esta misma pregunta.
        $answer = $request->filled('reply_id') ? $q->replies()->findOrFail($request->integer('reply_id')) : null;
        $this->discussion->resolve($q, $answer, $request->user());

        return $this->respond($request, $q);
    }

    /** DELETE /api/projects/{slug}/questions/{question}/resolve */
    public function reopen(Request $request, string $slug, int $question): JsonResponse
    {
        $q = $this->findQuestion($request, $slug, $question, 'update');
        $this->discussion->reopen($q, $request->user());

        return $this->respond($request, $q);
    }

    /**
     * Pregunta del proyecto, comprobando el permiso sobre el proyecto. Un privado ajeno responde 404.
     *
     * @throws ModelNotFoundException
     */
    private function findQuestion(Request $request, string $slug, int $questionId, string $ability): OpenQuestion
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        if (Gate::denies('view', $project)) {
            throw new ModelNotFoundException;
        }
        Gate::authorize($ability, $project);

        return $project->openQuestions()->findOrFail($questionId);
    }

    private function respond(Request $request, OpenQuestion $question, int $status = 200): JsonResponse
    {
        return response()->json(QuestionResponse::from($question->fresh(), $request->user())->toArray(), $status);
    }
}
