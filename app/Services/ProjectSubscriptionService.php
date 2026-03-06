<?php

namespace App\Services;

use App\Domain\ProjectSubscriberEntity;
use App\Repositories\ProjectSubscriberRepositoryInterface;
use Illuminate\Support\Str;

/**
 * Service layer for project subscription operations.
 * Delegates persistence to the repository; contains subscribe/unsubscribe logic.
 */
class ProjectSubscriptionService
{
    public function __construct(
        private readonly ProjectSubscriberRepositoryInterface $subscriberRepository
    ) {}

    /**
     * Subscribe an email to a project. Idempotent: returns existing subscriber if already subscribed.
     */
    public function subscribe(int $projectId, string $email): ProjectSubscriberEntity
    {
        $token = Str::uuid()->toString();

        return $this->subscriberRepository->findOrCreate($projectId, $email, $token);
    }

    /**
     * Remove subscription by token. Returns the project slug for redirect, or null if not found.
     */
    public function unsubscribe(string $token): ?string
    {
        return $this->subscriberRepository->deleteByToken($token);
    }

    /**
     * Get project slug for a subscriber token (e.g. for redirect without deleting).
     */
    public function getProjectSlugByToken(string $token): ?string
    {
        return $this->subscriberRepository->getProjectSlugByToken($token);
    }

    /**
     * Get all subscriber emails for a project (e.g. for notification job).
     *
     * @return array{email: string, unsubscribe_token: string}[]
     */
    public function getSubscribersForProject(int $projectId): array
    {
        $entities = $this->subscriberRepository->findAllByProjectId($projectId);

        return array_map(
            fn (ProjectSubscriberEntity $e) => [
                'email' => $e->getEmail(),
                'unsubscribe_token' => $e->getUnsubscribeToken(),
            ],
            $entities
        );
    }
}
