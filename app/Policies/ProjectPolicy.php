<?php

namespace App\Policies;

use App\Enums\ProjectVisibility;
use App\Models\Project;
use App\Models\User;

/**
 * Reglas de acceso a un proyecto: lo público lo ve cualquiera; ver lo privado, editarlo
 * (incluidas imagen y demos) y borrarlo solo lo puede su dueño.
 */
class ProjectPolicy
{
    /**
     * Ver la ficha completa; acepta visitantes sin sesión.
     */
    public function view(?User $user, Project $project): bool
    {
        return $project->visibility === ProjectVisibility::Public->value
            || $this->owns($user, $project);
    }

    /**
     * Editar la ficha o subir y quitar sus ficheros.
     */
    public function update(User $user, Project $project): bool
    {
        return $this->owns($user, $project);
    }

    /**
     * Borrar el proyecto con todas sus relaciones.
     */
    public function delete(User $user, Project $project): bool
    {
        return $this->owns($user, $project);
    }

    private function owns(?User $user, Project $project): bool
    {
        return $user !== null && $project->user_id === $user->id;
    }
}
