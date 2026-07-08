<?php

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Integration\Domain\TrackedRepository;
use App\Context\Integration\Domain\TrackedRepositoryRepositoryInterface;

class DeleteTrackedRepositoryProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly TrackedRepositoryRepositoryInterface $trackedRepositoryRepository,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        \assert($data instanceof TrackedRepository);

        $this->trackedRepositoryRepository->remove($data);

        return null;
    }
}
