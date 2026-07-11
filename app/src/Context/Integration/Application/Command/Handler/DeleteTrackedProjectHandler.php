<?php

declare(strict_types=1);

namespace App\Context\Integration\Application\Command\Handler;

use App\Context\Integration\Application\Command\DeleteTrackedProjectCommand;
use App\Context\Integration\Domain\TrackedProjectRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class DeleteTrackedProjectHandler
{
    public function __construct(
        private readonly TrackedProjectRepositoryInterface $trackedProjectRepository,
    ) {
    }

    public function __invoke(DeleteTrackedProjectCommand $command): void
    {
        $trackedProject = $this->trackedProjectRepository->findByIntegrationAndProviderProjectId(
            $command->integrationId,
            $command->providerProjectId,
        );

        if (null === $trackedProject) {
            return;
        }

        $this->trackedProjectRepository->remove($trackedProject);
    }
}
