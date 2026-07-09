<?php

namespace App\Context\Integration\Domain;

use App\Shared\Domain\OrganizationId;
use Symfony\Component\Uid\UuidV7;

class OAuthState
{
    private UuidV7 $id;
    private OrganizationId $organizationId;
    private ?UuidV7 $integrationId;
    private string $state;
    private \DateTimeImmutable $expiresAt;

    public function __construct(
        OrganizationId $organizationId,
        string $state,
        \DateTimeImmutable $expiresAt,
        ?UuidV7 $integrationId = null,
    ) {
        $this->id = new UuidV7();
        $this->organizationId = $organizationId;
        $this->state = $state;
        $this->expiresAt = $expiresAt;
        $this->integrationId = $integrationId;
    }

    public function getId(): UuidV7
    {
        return $this->id;
    }

    public function getOrganizationId(): OrganizationId
    {
        return $this->organizationId;
    }

    public function getIntegrationId(): ?UuidV7
    {
        return $this->integrationId;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function getExpiresAt(): \DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function isExpired(): bool
    {
        return new \DateTimeImmutable() > $this->expiresAt;
    }
}
