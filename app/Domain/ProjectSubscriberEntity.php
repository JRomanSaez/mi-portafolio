<?php

namespace App\Domain;

use DateTimeInterface;

/**
 * Suscriptor de un proyecto, sin dependencias del framework. Lo devuelve el repositorio.
 */
final class ProjectSubscriberEntity
{
    public function __construct(
        private ?int $id,
        private int $projectId,
        private string $email,
        private string $unsubscribeToken,
        private ?DateTimeInterface $confirmedAt = null,
        private ?DateTimeInterface $confirmationSentAt = null,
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

    /**
     * Token secreto de los enlaces de confirmar y darse de baja.
     */
    public function getUnsubscribeToken(): string
    {
        return $this->unsubscribeToken;
    }

    public function isConfirmed(): bool
    {
        return $this->confirmedAt !== null;
    }

    public function getConfirmationSentAt(): ?DateTimeInterface
    {
        return $this->confirmationSentAt;
    }
}
