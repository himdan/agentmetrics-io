<?php

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Context\Integration\Domain\TrackedRepositoryRepositoryInterface;
use Symfony\Component\Uid\UuidV7;

class TrackedRepositoryProvider implements ProviderInterface
{
    public function __construct(
        private readonly TrackedRepositoryRepositoryInterface $trackedRepositoryRepository,
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        return $this->trackedRepositoryRepository->findByIntegrationAndProviderRepoId(
            new UuidV7($uriVariables['integrationId']),
            $uriVariables['providerRepoId'],
        );
    }
}
