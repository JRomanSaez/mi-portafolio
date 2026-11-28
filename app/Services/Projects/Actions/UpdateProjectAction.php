<?php

namespace App\Services\Projects\Actions;

use App\Jobs\SendProjectUpdateNotificationJob;
use App\Models\Project;
use App\Services\Projects\Dtos\UpdateProjectData;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Guarda de una vez la ficha del editor: datos del proyecto, hitos, demos, infraestructura, funcionalidades y
 * preguntas abiertas, en una transacción; después programa el aviso a los suscriptores.
 */
class UpdateProjectAction
{
    private const MILESTONE_FIELDS = ['title', 'description', 'status', 'target_date', 'order'];

    private const DEMO_FIELDS = ['feature_id', 'type', 'title', 'url', 'description', 'status', 'file_path', 'mime'];

    private const FEATURE_FIELDS = ['title', 'description', 'status', 'modules', 'example_url', 'impact', 'is_featured'];

    // El estado (abierta/resuelta) no se toca desde el editor: lo cambia el debate.
    private const QUESTION_FIELDS = ['question', 'context', 'order'];

    /**
     * @throws Throwable si algo falla; la transacción deshace todo lo guardado.
     */
    public function handle(Project $project, UpdateProjectData $data): Project
    {
        $context = ['project_id' => $project->id, 'slug' => $project->slug, 'user_id' => $project->user_id];

        try {
            return DB::transaction(function () use ($project, $data) {
                $project->update($data->project());

                if ($data->milestones() !== null) {
                    $this->syncChildren($project, 'milestones', $data->milestones(), self::MILESTONE_FIELDS,
                        fn (array $m) => ['target_date' => ($m['target_date'] ?? null) ?: null] + $m);
                }
                if ($data->infra() !== null) {
                    $this->upsertInfra($project, $data->infra());
                }
                if ($data->features() !== null) {
                    $this->syncChildren($project, 'features', $data->features(), self::FEATURE_FIELDS,
                        fn (array $f) => [
                            'is_featured' => ! empty($f['is_featured']),
                            'modules' => is_string($f['modules'] ?? null) ? array_map('trim', explode(',', $f['modules'])) : ($f['modules'] ?? []),
                        ] + $f);
                }
                // Después de las funcionalidades: una demo solo puede apuntar a una funcionalidad de este proyecto.
                if ($data->demos() !== null) {
                    $featureIds = $project->features()->pluck('id')->all();
                    $this->syncChildren($project, 'demos', $data->demos(), self::DEMO_FIELDS,
                        fn (array $d) => ['feature_id' => in_array((int) ($d['feature_id'] ?? 0), $featureIds, true) ? (int) $d['feature_id'] : null] + $d);
                }
                if ($data->openQuestions() !== null) {
                    $this->syncChildren($project, 'openQuestions', $data->openQuestions(), self::QUESTION_FIELDS);
                }

                $updated = $project->refresh()->load(['milestones', 'demos', 'infra', 'features', 'openQuestions']);

                // Único por proyecto durante 2 h: varios guardados seguidos mandan un solo aviso.
                SendProjectUpdateNotificationJob::dispatch($updated->id)->delay(now()->addHours(2));

                return $updated;
            });
        } catch (Throwable $e) {
            Log::error('UpdateProject:failed', $context + ['error_class' => get_class($e), 'message' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Deja la relación como la lista recibida: actualiza los elementos que ya son de este proyecto, crea el resto
     * y borra los que faltan. Un id de otro proyecto nunca se actualiza (se trata como nuevo): así una petición
     * manipulada no puede tocar datos ajenos.
     *
     * @param  array<int, array<string, mixed>|object>  $items
     * @param  list<string>  $fields
     * @param  (callable(array<string, mixed>): array<string, mixed>)|null  $prepare
     */
    private function syncChildren(Project $project, string $relation, array $items, array $fields, ?callable $prepare = null): void
    {
        $existing = $project->{$relation}()->get()->keyBy('id');
        $keep = [];

        foreach ($items as $item) {
            $item = (array) $item;
            $values = Arr::only($prepare ? $prepare($item) : $item, $fields);
            $id = is_numeric($item['id'] ?? null) ? (int) $item['id'] : null;

            if ($id !== null && $existing->has($id)) {
                $existing[$id]->update($values);
                $keep[] = $id;
            } else {
                $keep[] = $project->{$relation}()->create($values)->id;
            }
        }

        $project->{$relation}()->whereNotIn('id', $keep)->delete();
    }

    /**
     * La infraestructura es un único grafo (nodos y enlaces) por proyecto.
     *
     * @param  array<string, mixed>  $infra
     */
    private function upsertInfra(Project $project, array $infra): void
    {
        $graph = $infra['graph'] ?? $infra;

        $project->infra()->updateOrCreate(
            ['project_id' => $project->id],
            [
                'graph' => ['nodes' => $graph['nodes'] ?? [], 'links' => $graph['links'] ?? []],
                'meta' => $infra['meta'] ?? null,
            ]
        );
    }
}
