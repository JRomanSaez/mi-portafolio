<?php

// app/Services/Actions/Projects/CheckProjectSlugAvailabilityAction.php
namespace App\Services\Projects\Actions;

use App\Models\Project;

class CheckProjectSlugAvailabilityAction
{
    public function handle(string $slug, ?int $ignoreId = null): bool
    {
        $q = Project::query()->where('slug', $slug);

        if ($ignoreId) {
            $q->where('id', '!=', $ignoreId);
        }

        // available => no existe
        return ! $q->exists();
    }
}
