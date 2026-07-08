<?php

namespace App\Context\Integration\Domain;

use App\Shared\Domain\OrganizationId;
use Symfony\Component\Uid\UuidV7;

class TrackedRepository
{
    private UuidV7 $id;
    private Integration $integration;
    private OrganizationId $organizationId;
    private ProviderType $providerType;
    private string $providerRepoId;
    private string $fullName;
    private string $name;
    private bool $isPrivate;
    private string $htmlUrl;
    private ?string $description;
    private string $defaultBranch;
    private \DateTimeImmutable $createdAt;

    public function __construct(
        Integration $integration,
        OrganizationId $organizationId,
        ProviderType $providerType,
        string $providerRepoId,
        string $fullName,
        string $name,
        bool $isPrivate,
        string $htmlUrl,
        ?string $description = null,
        string $defaultBranch = 'main',
    ) {
        $this->id = new UuidV7();
        $this->integration = $integration;
        $this->organizationId = $organizationId;
        $this->providerType = $providerType;
        $this->providerRepoId = $providerRepoId;
        $this->fullName = $fullName;
        $this->name = $name;
        $this->isPrivate = $isPrivate;
        $this->htmlUrl = $htmlUrl;
        $this->description = $description;
        $this->defaultBranch = $defaultBranch;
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

    public function getProviderRepoId(): string
    {
        return $this->providerRepoId;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isPrivate(): bool
    {
        return $this->isPrivate;
    }

    public function getHtmlUrl(): string
    {
        return $this->htmlUrl;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDefaultBranch(): string
    {
        return $this->defaultBranch;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
