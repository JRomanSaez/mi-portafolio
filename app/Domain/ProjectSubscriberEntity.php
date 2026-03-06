<?php

namespace App\Domain;

/**
 * Domain entity for a project subscriber.
 * Plain PHP object with getters/setters; no framework dependencies.
 */
final class ProjectSubscriberEntity
{
    public function __construct(
        private ?int $id,
        private int $projectId,
        private string $email,
        private string $unsubscribeToken,
        private ?\DateTimeInterface $createdAt = null,
        private ?\DateTimeInterface $updatedAt = null,
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProjectId(): int
    {
        return $this->projectId;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getUnsubscribeToken(): string
    {
        return $this->unsubscribeToken;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}
