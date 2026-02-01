<?php

namespace App\Services\Projects\Dtos;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

final class UpdateProjectData
{
    /** @var array<string,mixed> */
    private array $project;

    /** @var array<int,array<string,mixed>>|null */
    private ?array $milestones;

    /** @var array<int,array<string,mixed>>|null */
    private ?array $demos;

    /** @var array<string,mixed>|null */
    private ?array $infra;

    /** @var array<int,array<string,mixed>>|null */
    private ?array $features;

    /** @var array<int,array<string,mixed>>|null */
    private ?array $contributors;

    /** @var array<int,array<string,mixed>>|null */
    private ?array $openQuestions;

    /** @var array<int,array<string,mixed>>|null */
    private ?array $updateLogs;

    private function __construct(
        array $project,
        ?array $milestones = null,
        ?array $demos = null,
        ?array $infra = null,
        ?array $features = null,
        ?array $contributors = null,
        ?array $openQuestions = null,
        ?array $updateLogs = null,
    ) {
        $this->project = $project;
        $this->milestones = $milestones;
        $this->demos = $demos;
        $this->infra = $infra;
        $this->features = $features;
        $this->contributors = $contributors;
        $this->openQuestions = $openQuestions;
        $this->updateLogs = $updateLogs;
    }

    /**
     * Crea el DTO desde un payload que puede venir:
     * - anidado (ideal): ['project'=>..., 'milestones'=>..., ...]
     * - plano (tu caso): ['id'=>..., 'slug'=>..., 'milestones'=>..., ...]
     */
    public static function fromArray(array $input): self
    {
        // Caso 1: ya viene bien
        if (isset($input['project']) && is_array($input['project'])) {
            $project = $input['project'];
        } else {
            // Caso 2: viene plano -> construimos 'project' con las keys del modelo
            // Ajusta esta lista a tus columnas reales del proyecto
            $projectKeys = [
                'slug',
                'name',
                'tagline',
                'description',
                'status',
                'progress',
                'version',
                'visibility',
                'project_image',
            ];

            $project = Arr::only($input, $projectKeys);

            // Si te llega "id" en plano y NO quieres que se actualice, no lo metas.
            // Si por tu lógica lo necesitas para algo, mételo aparte, no en update().
        }

        return new self(
            project: $project,
            milestones: isset($input['milestones']) && is_array($input['milestones']) ? $input['milestones'] : null,
            demos: isset($input['demos']) && is_array($input['demos']) ? $input['demos'] : null,
            infra: isset($input['infra']) && is_array($input['infra']) ? $input['infra'] : null,
            features: isset($input['features']) && is_array($input['features']) ? $input['features'] : null,
            contributors: isset($input['contributors']) && is_array($input['contributors']) ? $input['contributors'] : null,
            openQuestions: isset($input['open_questions']) && is_array($input['open_questions']) ? $input['open_questions'] : null,
            updateLogs: isset($input['update_logs']) && is_array($input['update_logs']) ? $input['update_logs'] : null,
        );
    }

    public static function fromRequest(Request $request): self
    {
        // Si usas FormRequest, aquí puedes pasar $request->validated()
        return self::fromArray($request->all());
    }

    /** @return array<string,mixed> */
    public function project(): array
    {
        return $this->project;
    }

    /** @return array<int,array<string,mixed>>|null */
    public function milestones(): ?array
    {
        return $this->milestones;
    }

    /** @return array<int,array<string,mixed>>|null */
    public function demos(): ?array
    {
        return $this->demos;
    }

    /** @return array<string,mixed>|null */
    public function infra(): ?array
    {
        return $this->infra;
    }

    /** @return array<int,array<string,mixed>>|null */
    public function features(): ?array
    {
        return $this->features;
    }

    /** @return array<int,array<string,mixed>>|null */
    public function contributors(): ?array
    {
        return $this->contributors;
    }

    /** @return array<int,array<string,mixed>>|null */
    public function openQuestions(): ?array
    {
        return $this->openQuestions;
    }

    /** @return array<int,array<string,mixed>>|null */
    public function updateLogs(): ?array
    {
        return $this->updateLogs;
    }

    public function hasMilestones(): bool { return !empty($this->milestones); }
    public function hasDemos(): bool { return !empty($this->demos); }
    public function hasInfra(): bool { return !empty($this->infra); }
    public function hasFeatures(): bool { return !empty($this->features); }

    /**
     * Si quieres seguir pasando array a otras capas.
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'project' => $this->project,
            'milestones' => $this->milestones,
            'demos' => $this->demos,
            'infra' => $this->infra,
            'features' => $this->features,
            'contributors' => $this->contributors,
            'open_questions' => $this->openQuestions,
            'update_logs' => $this->updateLogs,
        ];
    }
}
