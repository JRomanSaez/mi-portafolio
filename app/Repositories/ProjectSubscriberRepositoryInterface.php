<?php

namespace App\Repositories;

use App\Domain\ProjectSubscriberEntity;

/**
 * Persistencia de suscriptores de proyectos; el email se guarda normalizado (minúsculas, sin espacios).
 */
interface ProjectSubscriberRepositoryInterface
{
    /**
     * Crea la suscripción (sin confirmar) o devuelve la que ya existe para ese proyecto y email.
     */
    public function findOrCreate(int $projectId, string $email, string $newToken): ProjectSubscriberEntity;

    /**
     * Anota cuándo se envió el último correo de confirmación (para no reenviarlo en bucle).
     */
    public function markConfirmationSent(int $subscriberId): void;

    /**
     * Confirma la suscripción del token (idempotente). Devuelve el slug del proyecto, o null si no existe.
     */
    public function confirmByToken(string $token): ?string;

    /**
     * Borra la suscripción del token. Devuelve el slug del proyecto, o null si no existe.
     */
    public function deleteByToken(string $token): ?string;

    /**
     * Suscriptores confirmados de un proyecto (los únicos que reciben avisos).
     *
     * @return ProjectSubscriberEntity[]
     */
    public function findConfirmedByProjectId(int $projectId): array;
}
