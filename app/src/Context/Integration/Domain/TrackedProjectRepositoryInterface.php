<?php

declare(strict_types=1);

namespace App\Context\Integration\Domain;

use Symfony\Component\Uid\UuidV7;

interface TrackedProjectRepositoryInterface
{
    public function save(TrackedProject $trackedProject): void;

    public function findById(UuidV7 $id): ?TrackedProject;

    /** @return TrackedProject[] */
    public function findByIntegration(UuidV7 $integrationId): array;

    public function findByIntegrationAndProviderProjectId(UuidV7 $integrationId, string $providerProjectId): ?TrackedProject;

    public function remove(TrackedProject $trackedProject): void;
}
