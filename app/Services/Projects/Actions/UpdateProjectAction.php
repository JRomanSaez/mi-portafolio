<?php

namespace App\Services\Projects\Actions;

use App\Models\Project;
use App\Models\Milestone;
use App\Models\Demo;
use App\Models\Feature;
use App\Services\Projects\Dtos\UpdateProjectData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

class UpdateProjectAction
{

    public function handle(Project $project, UpdateProjectData $data): Project
    {
        return DB::transaction(function () use ($project, $data) {

            // 1) Update proyecto
            $project->update($data->project());

            // 2) Milestones
            if ($data->milestones() !== null) {
                $this->syncMilestones($project, $data->milestones());
            }

            // 3) Demos
            if ($data->demos() !== null) {
                $this->syncDemos($project, $data->demos());
            }

            // 4) Infra
            if ($data->infra() !== null) {
                $this->upsertInfra($project, $data->infra());
            }

            // 5) Features
            if ($data->features() !== null) {
                $this->syncFeatures($project, $data->features());
            }

            return $project->refresh()->load(['milestones', 'demos', 'infra', 'features']);
        });
    }

    /*************************************************
     * Métodos privados
     ************************************************/


    private function syncMilestones(Project $project, array $milestones): void
    {
        $incoming = collect($milestones)->map(fn($m) => is_array($m) ? $m : (array) $m);

        $incomingIds = $incoming->pluck('id')
            ->filter(fn($id) => is_numeric($id))
            ->map(fn($id) => (int) $id)
            ->values();

        // 1) borrar los que ya no vienen (comparando solo contra ids reales)
        $project->milestones()
            ->when($incomingIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $incomingIds))
            ->when($incomingIds->isEmpty(), fn($q) => $q)
            ->delete();

        $normalize = function (array $m) use ($project) {
            $data = Arr::only($m, [
                'title',
                'description',
                'status',
                'target_date',
                'order',
            ]);

            $data['project_id'] = $project->id;
            $data['updated_at'] = now();

            return $data;
        };

        $toUpdate = $incoming->filter(fn($m) => !empty($m['id']) && is_numeric($m['id']));
        $toInsert = $incoming->filter(fn($m) => empty($m['id']) || !is_numeric($m['id']));

        // 2) update
        if ($toUpdate->isNotEmpty()) {
            $rows = $toUpdate->map(function ($m) use ($normalize) {
                $data = $normalize($m);
                $data['id'] = (int) $m['id'];
                $data['created_at'] = $m['created_at'] ?? now();
                return $data;
            })->toArray();

            Milestone::upsert(
                $rows,
                ['id'],
                ['project_id', 'title', 'description', 'status', 'target_date', 'order', 'updated_at']
            );
        }

        // 3) insert
        if ($toInsert->isNotEmpty()) {
            $rows = $toInsert->map(function ($m) use ($normalize) {
                $data = $normalize($m);
                $data['created_at'] = now();
                return $data;
            })->toArray();

            Milestone::insert($rows);
        }
    }


    private function syncDemos(Project $project, array $demos): void
    {
        $incoming = collect($demos)->map(fn($d) => is_array($d) ? $d : (array) $d);

        // Solo IDs numéricos reales
        $incomingIds = $incoming->pluck('id')->filter(fn($id) => is_numeric($id))->values();

        // 1) Borra los que ya no vienen
        $project->demos()
            ->when($incomingIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $incomingIds))
            ->when($incomingIds->isEmpty(), fn($q) => $q)
            ->delete();

        // Separar nuevos vs existentes
        $new = $incoming->filter(fn($d) => empty($d['id']) || !is_numeric($d['id']));
        $existing = $incoming->filter(fn($d) => !empty($d['id']) && is_numeric($d['id']));

        // 2) Crear nuevos (sin id)
        $newRows = $new->map(function ($d) use ($project) {
            return [
                'project_id' => $project->id,
                'type' => $d['type'] ?? null,
                'title' => $d['title'] ?? '',
                'url' => $d['url'] ?? null,
                'description' => $d['description'] ?? '',
                'status' => $d['status'] ?? 'draft',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->values()->all();

        if (!empty($newRows)) {
            $project->demos()->createMany($newRows);
        }

        // 3) Upsert existentes (con id int)
        $rows = $existing->map(function ($d) use ($project) {
            return [
                'id' => (int) $d['id'],
                'project_id' => $project->id,
                'type' => $d['type'] ?? null,
                'title' => $d['title'] ?? '',
                'url' => $d['url'] ?? null,
                'description' => $d['description'] ?? '',
                'status' => $d['status'] ?? 'draft',
                'updated_at' => now(),
            ];
        })->values()->all();

        if (!empty($rows)) {
            Demo::upsert(
                $rows,
                ['id'],
                ['project_id', 'type', 'title', 'url', 'description', 'status', 'updated_at']
            );
        }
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

        // ids válidos (solo numéricos)
        $incomingIds = $incoming->pluck('id')
            ->filter(fn($id) => is_numeric($id))
            ->map(fn($id) => (int) $id)
            ->values();

        // 1) Borra los que ya no vienen (solo compara contra ids reales)
        $project->features()
            ->when($incomingIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $incomingIds))
            ->when($incomingIds->isEmpty(), fn($q) => $q)
            ->delete();

        $normalize = function (array $f) use ($project) {
            $data = Arr::only($f, [
                'title',
                'description',
                'status',
                'modules',
                'example_url',
                'impact',
                'is_featured',
            ]);

            $data['project_id'] = $project->id;

            if (array_key_exists('is_featured', $data)) {
                $data['is_featured'] = (bool) $data['is_featured'];
            }

            // si modules llega como string "a,b,c" lo pasas a json o lo guardas tal cual (según tu BD)
            // aquí asumo que quieres JSON en TEXT/JSON:
            if (array_key_exists('modules', $data)) {
                if (is_string($data['modules'])) {
                    $arr = collect(explode(',', $data['modules']))->map(fn($s) => trim($s))->filter()->values();
                    $data['modules'] = $arr->toJson(JSON_UNESCAPED_UNICODE);
                } elseif (is_array($data['modules'])) {
                    $data['modules'] = json_encode($data['modules'], JSON_UNESCAPED_UNICODE);
                }
            }

            $data['updated_at'] = now();

            return $data;
        };

        $toUpdate = $incoming->filter(fn($f) => !empty($f['id']) && is_numeric($f['id']));
        $toInsert = $incoming->filter(fn($f) => empty($f['id']) || !is_numeric($f['id']));

        // 2) Updates (upsert por id)
        if ($toUpdate->isNotEmpty()) {
            $rows = $toUpdate->map(function ($f) use ($normalize) {
                $data = $normalize($f);
                $data['id'] = (int) $f['id']; // id REAL
                $data['created_at'] = $f['created_at'] ?? now();
                return $data;
            })->toArray();

            Feature::upsert(
                $rows,
                ['id'],
                ['project_id', 'title', 'description', 'status', 'modules', 'example_url', 'impact', 'is_featured', 'updated_at']
            );
        }

        // 3) Inserts (createMany / insert)
        if ($toInsert->isNotEmpty()) {
            $rows = $toInsert->map(function ($f) use ($normalize) {
                $data = $normalize($f);
                $data['created_at'] = now();
                return $data;
            })->toArray();

            Feature::insert($rows);
        }
    }
}
