<?php

declare(strict_types=1);

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Context\Integration\Domain\TrackedProjectRepositoryInterface;

class TrackedProjectProvider implements ProviderInterface
{
    public function __construct(
        private readonly TrackedProjectRepositoryInterface $trackedProjectRepository,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        return $this->trackedProjectRepository->findByIntegrationAndProviderProjectId(
            $uriVariables['integrationId'],
            $uriVariables['providerProjectId'],
        );
    }
}
