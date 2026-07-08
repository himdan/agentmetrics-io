<?php

namespace App\Context\Integration\Domain;

use Symfony\Component\Uid\UuidV7;

interface IntegrationRepositoryInterface
{
    public function save(Integration $integration): void;

    public function findById(UuidV7 $id): ?Integration;

    public function findByOrganizationAndType(UuidV7 $organizationId, string $providerType): ?Integration;

    public function findActiveByType(string $providerType): array;

    public function findByOrganization(UuidV7 $organizationId): array;

    public function remove(Integration $integration): void;
}
