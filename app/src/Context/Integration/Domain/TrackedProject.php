<?php

declare(strict_types=1);

namespace App\Context\Integration\Domain;

use App\Shared\Domain\OrganizationId;
use Symfony\Component\Uid\UuidV7;

class TrackedProject
{
    private UuidV7 $id;
    private Integration $integration;
    private OrganizationId $organizationId;
    private ProviderType $providerType;
    private string $providerProjectId;
    private string $title;
    private \DateTimeImmutable $createdAt;

    public function __construct(
        Integration $integration,
        OrganizationId $organizationId,
        ProviderType $providerType,
        string $providerProjectId,
        string $title,
    ) {
        $this->id = new UuidV7();
        $this->integration = $integration;
        $this->organizationId = $organizationId;
        $this->providerType = $providerType;
        $this->providerProjectId = $providerProjectId;
        $this->title = $title;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): UuidV7
    {
        return $this->id;
    }

    public function getIntegration(): Integration
    {
        return $this->integration;
    }

    public function getOrganizationId(): OrganizationId
    {
        return $this->organizationId;
    }

    public function getProviderType(): ProviderType
    {
        return $this->providerType;
    }

    public function getProviderProjectId(): string
    {
        return $this->providerProjectId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
