<?php

namespace App\Services\Projects\Actions;

use App\Models\Project;
use App\Models\ProjectView;
use Illuminate\Support\Facades\DB;

class RecordProjectViewAction
{
    /**
     * Records a unique project view for a given session token.
     * The token is SHA-256 hashed before storage to avoid persisting raw client identifiers.
     * Uses an insert-ignore strategy to avoid race conditions on the unique index.
     */
    public function handle(Project $project, string $rawSessionToken): void
    {
        $hashedToken = hash('sha256', $rawSessionToken);

        DB::table('project_views')->insertOrIgnore([
            'project_id'    => $project->id,
            'session_token' => $hashedToken,
            'created_at'    => now(),
        ]);
    }
}
