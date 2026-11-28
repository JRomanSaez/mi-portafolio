<?php

namespace App\Services;

use App\Domain\ProjectSubscriberEntity;
use App\Mail\SubscriptionConfirmationMail;
use App\Models\Project;
use App\Repositories\ProjectSubscriberRepositoryInterface;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Altas, confirmaciones y bajas de suscriptores a los avisos de un proyecto (doble confirmación por correo).
 */
class ProjectSubscriptionService
{
    /** Minutos mínimos entre dos correos de confirmación al mismo email y proyecto. */
    public const CONFIRMATION_RESEND_MINUTES = 10;

    public function __construct(
        private readonly ProjectSubscriberRepositoryInterface $subscriberRepository
    ) {}

    /**
     * Pide seguir un proyecto: crea la suscripción sin confirmar y encola el correo con el enlace.
     * Idempotente y mudo: si ya está confirmada o el correo se mandó hace poco, no hace nada,
     * así nadie puede saber quién sigue qué ni usarlo para inundar un buzón.
     */
    public function subscribe(Project $project, string $email): void
    {
        $subscriber = $this->subscriberRepository->findOrCreate($project->id, $email, Str::uuid()->toString());

        if ($subscriber->isConfirmed() || $this->confirmationRecentlySent($subscriber)) {
            return;
        }

        Mail::to($subscriber->getEmail())->queue(
            new SubscriptionConfirmationMail($project, $subscriber->getUnsubscribeToken())
        );
        $this->subscriberRepository->markConfirmationSent((int) $subscriber->getId());
    }

    /**
     * Confirma la suscripción del enlace. Devuelve el slug del proyecto, o null si el token no existe.
     */
    public function confirm(string $token): ?string
    {
        return $this->subscriberRepository->confirmByToken($token);
    }

    /**
     * Borra la suscripción del enlace. Devuelve el slug del proyecto, o null si el token no existe.
     */
    public function unsubscribe(string $token): ?string
    {
        return $this->subscriberRepository->deleteByToken($token);
    }

    /**
     * Destinatarios de los avisos de un proyecto: solo los confirmados.
     *
     * @return array{email: string, unsubscribe_token: string}[]
     */
    public function getSubscribersForProject(int $projectId): array
    {
        return array_map(
            fn (ProjectSubscriberEntity $e) => [
                'email' => $e->getEmail(),
                'unsubscribe_token' => $e->getUnsubscribeToken(),
            ],
            $this->subscriberRepository->findConfirmedByProjectId($projectId)
        );
    }

    private function confirmationRecentlySent(ProjectSubscriberEntity $subscriber): bool
    {
        $sentAt = $subscriber->getConfirmationSentAt();

        return $sentAt !== null
            && $sentAt > now()->subMinutes(self::CONFIRMATION_RESEND_MINUTES);
    }
}
