<?php

namespace App\Repositories;

use App\Domain\ProjectSubscriberEntity;

interface ProjectSubscriberRepositoryInterface
{
    /**
     * Find a subscriber by unique unsubscribe token.
     */
    public function findByToken(string $token): ?ProjectSubscriberEntity;

    /**
     * Find a subscriber by project id and email, or null if none.
     */
    public function findByProjectAndEmail(int $projectId, string $email): ?ProjectSubscriberEntity;

    /**
     * Create a new subscription or return the existing one (idempotent).
     * When creating, a new unsubscribe token is generated.
     */
    public function findOrCreate(int $projectId, string $email, string $newToken): ProjectSubscriberEntity;

    /**
     * Delete the subscriber identified by the given token.
     * Returns the project slug before deleting, for redirect URL; null if not found.
     */
    public function deleteByToken(string $token): ?string;

    /**
     * Return the project slug for the subscriber with the given token, or null.
     */
    public function getProjectSlugByToken(string $token): ?string;

    /**
     * Return all subscribers for a project (e.g. for sending notifications).
     *
     * @return ProjectSubscriberEntity[]
     */
    public function findAllByProjectId(int $projectId): array;
}
