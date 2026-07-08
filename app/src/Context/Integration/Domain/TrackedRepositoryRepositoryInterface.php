<?php

namespace App\Context\Integration\Domain;

use Symfony\Component\Uid\UuidV7;

interface TrackedRepositoryRepositoryInterface
{
    public function save(TrackedRepository $trackedRepository): void;

    public function findById(UuidV7 $id): ?TrackedRepository;

    public function findByIntegration(UuidV7 $integrationId): array;

    public function findByIntegrationAndProviderRepoId(UuidV7 $integrationId, string $providerRepoId): ?TrackedRepository;

    public function remove(TrackedRepository $trackedRepository): void;
}
