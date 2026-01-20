<?php

namespace App\Services\Projects\Actions;

use App\Models\Project;
use App\Models\Milestone;
use App\Models\Demo;
use App\Models\Feature;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

class UpdateProjectAction
{

    public function handle(Project $project, array $data): Project
    {
        return DB::transaction(function () use ($project, $data) {

            // 1) Update proyecto
            $project->update($data['project']);

            // 2) Milestones
            if (isset($data['milestones'])) {
                $this->syncMilestones($project, $data['milestones']);
            }

            // 3) Demos 
            if (isset($data['demos'])) {
                $this->syncDemos($project, $data['demos']);
            }

            // 4) Infra
            if (isset($data['infra'])) {
                $this->upsertInfra($project, $data['infra']);
            }

            // Features
            if (isset($data['features'])) {
                $this->syncFeatures($project, $data['features']);
            }

            // 5) Devuelve modelo consistente
            return $project->refresh()->load(['milestones', 'demos', 'infra']);
        });
    }

    /*************************************************
     * Métodos privados
     ************************************************/


    private function syncMilestones(Project $project, array $milestones): void
    {
        $incoming = collect($milestones)->map(function ($m) {
            // Asegura estructura array
            return is_array($m) ? $m : (array) $m;
        });

        // IDs que vienen (solo los existentes)
        $incomingIds = $incoming->pluck('id')->filter()->values();

        // 1) Borrar los que ya no vienen en el payload
        // (si no viene ninguno con id, borra todos)
        $project->milestones()
            ->when(
                $incomingIds->isNotEmpty(),
                fn($q) => $q->whereNotIn('id', $incomingIds)
            )
            ->when(
                $incomingIds->isEmpty(),
                fn($q) => $q
            )
            ->delete();

        // 2) Upsert (actualiza o crea)
        $rows = $incoming->map(function ($m) use ($project) {
            // Campos permitidos (respeta $fillable del modelo)
            $data = Arr::only($m, [
                'id',
                'title',
                'description',
                'status',
                'target_date',
                'order',
            ]);

            // Nunca confíes en project_id entrante
            $data['project_id'] = $project->id;

            // timestamps (upsert no los rellena solo)
            $data['updated_at'] = now();
            $data['created_at'] = $m['id'] ? ($m['created_at'] ?? now()) : now();

            return $data;
        })->toArray();

        Milestone::upsert(
            $rows,
            ['id'],
            ['project_id', 'title', 'description', 'status', 'target_date', 'order', 'updated_at']
        );
    }

    private function syncDemos(Project $project, array $demos): void
    {
        $incoming = collect($demos)->map(fn($d) => is_array($d) ? $d : (array) $d);

        $incomingIds = $incoming->pluck('id')->filter()->values();

        // 1) Borra los que ya no vienen
        $project->demos()
            ->when($incomingIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $incomingIds))
            ->when($incomingIds->isEmpty(), fn($q) => $q)
            ->delete();

        // 2) Upsert (update o insert)
        $rows = $incoming->map(function ($d) use ($project) {
            $data = Arr::only($d, [
                'id',
                'type',
                'title',
                'url',
                'description',
                'status',
                'order',
            ]);

            $data['project_id'] = $project->id;
            $data['updated_at'] = now();
            $data['created_at'] = !empty($d['id']) ? ($d['created_at'] ?? now()) : now();

            return $data;
        })->toArray();

        Demo::upsert(
            $rows,
            ['id'],
            ['project_id', 'type', 'title', 'url', 'description', 'status', 'order', 'updated_at']
        );
    }

    private function upsertInfra(Project $project, array $infra): void
    {
        $graph = $infra['graph'] ?? $infra; // si envías solo graph
        $meta  = $infra['meta'] ?? null;

        // Asegura estructura mínima
        $graph = [
            'nodes' => $graph['nodes'] ?? [],
            'links' => $graph['links'] ?? [],
        ];

        $project->infra()->updateOrCreate(
            ['project_id' => $project->id],
            [
                'graph' => $graph, // ✅ array
                'meta'  => $meta,  // ✅ array o null
            ]
        );
    }
    private function syncFeatures(Project $project, array $features): void
    {
        $incoming = collect($features)->map(fn($f) => is_array($f) ? $f : (array) $f);

        $incomingIds = $incoming->pluck('id')->filter()->values();

        // 1) Borra los que ya no vienen
        $project->features()
            ->when($incomingIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $incomingIds))
            ->when($incomingIds->isEmpty(), fn($q) => $q)
            ->delete();

        // 2) Upsert (update o insert)
        $rows = $incoming->map(function ($f) use ($project) {
            $data = Arr::only($f, [
                'id',
                'title',
                'description',
                'status',
                'modules',
                'example_url',
                'impact',
                'is_featured',
                'order',
            ]);

            $data['project_id'] = $project->id;

            // Normaliza boolean
            if (array_key_exists('is_featured', $data)) {
                $data['is_featured'] = (bool) $data['is_featured'];
            }

            // Si tu columna modules es TEXT, guarda JSON.
            // Si es JSON nativa, esto también funciona (solo que guardas string).
            // Ajusta según tu migración.
            if (array_key_exists('modules', $data) && is_array($data['modules'])) {
                $data['modules'] = json_encode($data['modules'], JSON_UNESCAPED_UNICODE);
            }

            $data['updated_at'] = now();
            $data['created_at'] = !empty($f['id']) ? ($f['created_at'] ?? now()) : now();

            return $data;
        })->toArray();

        Feature::upsert(
            $rows,
            ['id'],
            [
                'project_id',
                'title',
                'description',
                'status',
                'modules',
                'example_url',
                'impact',
                'is_featured',
                'order',
                'updated_at',
            ]
        );
    }
}
