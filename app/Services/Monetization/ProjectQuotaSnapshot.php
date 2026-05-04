<?php

namespace App\Services\Monetization;

class ProjectQuotaSnapshot
{
    public function __construct(
        public readonly int $used,
        public readonly ?int $limit,
        public readonly ?int $remaining,
    ) {}



    public function canCreateProject(): bool
    {
        return $this->limit === null || $this->used < $this->limit;
    }


    public function toArray(): array
    {
        return [
            'used' => $this->used,
            'limit' => $this->limit,
            'remaining' => $this->remaining,
            'can_create_project' => $this->canCreateProject(),
        ];
    }
}
