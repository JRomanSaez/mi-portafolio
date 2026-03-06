<?php

namespace App\Services\Projects\Actions;

use App\Jobs\SendProjectUpdateNotificationJob;
use App\Models\Demo;
use App\Models\Feature;
use App\Models\Milestone;
use App\Models\Project;
use App\Services\Projects\Dtos\UpdateProjectData;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class UpdateProjectAction
{
    public function handle(Project $project, UpdateProjectData $data): Project
    {
        $context = [
            'project_id' => $project->id,
            'slug' => $project->slug,
            'user_id' => $project->user_id,
        ];

        try {
            return DB::transaction(function () use ($project, $data, $context) {

                Log::info('UpdateProject:start', $context);

                // 1) Proyecto
                Log::debug('UpdateProject:project:update', $context);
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

                $updated = $project->refresh()->load(['milestones', 'demos', 'infra', 'features']);

                // Dispatch a delayed notification to all subscribers.
                // ShouldBeUnique ensures only one job per project is queued
                // at a time, so multiple saves within the 2-hour window
                // result in a single email being sent.
                SendProjectUpdateNotificationJob::dispatch($updated->id)
                    ->delay(now()->addHours(2));

                return $updated;
            });
        } catch (Throwable $e) {
            Log::error('UpdateProject:failed', $context + [
                'error_class' => get_class($e),
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }

    /* =======================================================
     * Milestones
     * =======================================================
     */

    private function syncMilestones(Project $project, array $milestones): void
    {
        $incoming = collect($milestones)->map(fn($m) => is_array($m) ? $m : (array) $m);

        $incomingIds = $incoming->pluck('id')
            ->filter(fn($id) => is_numeric($id))
            ->map(fn($id) => (int) $id)
            ->values();

        $project->milestones()
            ->when($incomingIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $incomingIds))
            ->when($incomingIds->isEmpty(), fn($q) => $q)
            ->delete();

        $normalize = function (array $m) use ($project) {
            unset($m['created_at'], $m['updated_at']);

            return array_merge(
                Arr::only($m, ['title', 'description', 'status', 'target_date', 'order']),
                [
                    'project_id' => $project->id,
                    'updated_at' => now(),
                ]
            );
        };

        $toUpdate = $incoming->filter(fn($m) => !empty($m['id']) && is_numeric($m['id']));
        $toInsert = $incoming->filter(fn($m) => empty($m['id']) || !is_numeric($m['id']));

        if ($toUpdate->isNotEmpty()) {
            Milestone::upsert(
                $toUpdate->map(fn($m) => $normalize($m) + ['id' => (int) $m['id']])->all(),
                ['id'],
                ['project_id', 'title', 'description', 'status', 'target_date', 'order', 'updated_at']
            );
        }

        if ($toInsert->isNotEmpty()) {
            $project->milestones()->createMany(
                $toInsert->map(fn($m) => Arr::except($normalize($m), 'updated_at'))->all()
            );
        }
    }

    /* =======================================================
     * Demos
     * =======================================================
     */

    private function syncDemos(Project $project, array $demos): void
    {
        $incoming = collect($demos)->map(fn($d) => is_array($d) ? $d : (array) $d);

        $incoming = collect($demos)->map(fn($d) => (array) $d);
        $incomingIds = $incoming->pluck('id')->filter(fn($id) => is_numeric($id))->values();

        $project->demos()
            ->when($incomingIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $incomingIds))
            ->when($incomingIds->isEmpty(), fn($q) => $q)
            ->delete();

        $new = $incoming->filter(fn($d) => empty($d['id']) || !is_numeric($d['id']));
        $existing = $incoming->filter(fn($d) => !empty($d['id']) && is_numeric($d['id']));

        $demoKeys = ['type', 'title', 'url', 'description', 'status', 'file_path', 'mime'];

        if ($new->isNotEmpty()) {
            $project->demos()->createMany(
                $new->map(fn($d) => Arr::only($d, $demoKeys) + ['project_id' => $project->id])->all()
            );
        }

        if ($existing->isNotEmpty()) {
            Demo::upsert(
                $existing->map(fn($d) => Arr::only($d, $demoKeys) + [
                    'id' => (int) $d['id'],
                    'project_id' => $project->id,
                    'updated_at' => now(),
                ])->all(),
                ['id'],
                ['project_id', 'type', 'title', 'url', 'description', 'status', 'file_path', 'mime', 'updated_at']
            );
        }
    }

    /* =======================================================
     * Infra
     * =======================================================
     */

    private function upsertInfra(Project $project, array $infra): void
    {

        $graph = $infra['graph'] ?? $infra;
        $meta  = $infra['meta'] ?? null;

        $project->infra()->updateOrCreate(
            ['project_id' => $project->id],
            [
                'graph' => [
                    'nodes' => $graph['nodes'] ?? [],
                    'links' => $graph['links'] ?? [],
                ],
                'meta' => $meta,
            ]
        );
    }

    /* =======================================================
     * Features
     * =======================================================
     */

    private function syncFeatures(Project $project, array $features): void
    {
        $incoming = collect($features)->map(fn($f) => (array) $f);

        $incomingIds = $incoming->pluck('id')
            ->filter(fn($id) => is_numeric($id))
            ->map(fn($id) => (int) $id)
            ->values();

        $project->features()
            ->when($incomingIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $incomingIds))
            ->when($incomingIds->isEmpty(), fn($q) => $q)
            ->delete();

        $normalize = function (array $f) use ($project) {
            unset($f['created_at'], $f['updated_at']);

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
            $data['is_featured'] = !empty($data['is_featured']);

            if (isset($data['modules'])) {
                $data['modules'] = json_encode(
                    is_array($data['modules']) ? $data['modules'] : explode(',', $data['modules']),
                    JSON_UNESCAPED_UNICODE
                );
            }

            return $data;
        };

        $toUpdate = $incoming->filter(fn($f) => !empty($f['id']) && is_numeric($f['id']));
        $toInsert = $incoming->filter(fn($f) => empty($f['id']) || !is_numeric($f['id']));

        if ($toUpdate->isNotEmpty()) {
            Feature::upsert(
                $toUpdate->map(fn($f) => $normalize($f) + [
                    'id' => (int) $f['id'],
                    'updated_at' => now(),
                ])->all(),
                ['id'],
                ['project_id', 'title', 'description', 'status', 'modules', 'example_url', 'impact', 'is_featured', 'updated_at']
            );
        }

        if ($toInsert->isNotEmpty()) {
            $project->features()->createMany(
                $toInsert->map(fn($f) => $normalize($f))->all()
            );
        }
    }
}
