<?php

declare(strict_types=1);

namespace App\Context\Integration\Application\Command\Handler;

use App\Context\Integration\Application\Command\SaveTrackedProjectCommand;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;
use App\Context\Integration\Domain\ProviderType;
use App\Context\Integration\Domain\TrackedProject;
use App\Context\Integration\Domain\TrackedProjectRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SaveTrackedProjectHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly TrackedProjectRepositoryInterface $trackedProjectRepository,
    ) {
    }

    public function __invoke(SaveTrackedProjectCommand $command): TrackedProject
    {
        $integration = $this->integrationRepository->findById($command->integrationId);
        if (!$integration) {
            throw new \InvalidArgumentException('Integration not found');
        }

        $trackedProject = new TrackedProject(
            integration: $integration,
            organizationId: $integration->getOrganizationId(),
            providerType: ProviderType::from($integration->getProviderType()),
            providerProjectId: $command->providerProjectId,
            title: $command->title,
        );

        $this->trackedProjectRepository->save($trackedProject);

        return $trackedProject;
    }
}
