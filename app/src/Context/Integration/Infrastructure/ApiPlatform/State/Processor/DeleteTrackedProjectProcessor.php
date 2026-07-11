<?php

declare(strict_types=1);

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Integration\Domain\TrackedProject;
use App\Context\Integration\Domain\TrackedProjectRepositoryInterface;

class DeleteTrackedProjectProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly TrackedProjectRepositoryInterface $trackedProjectRepository,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        \assert($data instanceof TrackedProject);

        $this->trackedProjectRepository->remove($data);

        return null;
    }
}
