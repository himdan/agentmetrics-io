<?php

namespace App\Context\Integration\Application\Command\Handler;

use App\Context\Integration\Application\Command\SaveTrackedRepositoryCommand;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;
use App\Context\Integration\Domain\ProviderType;
use App\Context\Integration\Domain\TrackedRepository;
use App\Context\Integration\Domain\TrackedRepositoryRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SaveTrackedRepositoryHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly TrackedRepositoryRepositoryInterface $trackedRepositoryRepository,
    ) {
    }

    public function __invoke(SaveTrackedRepositoryCommand $command): TrackedRepository
    {
        $integration = $this->integrationRepository->findById($command->integrationId);
        if (!$integration) {
            throw new \InvalidArgumentException('Integration not found');
        }

        $trackedRepository = new TrackedRepository(
            integration: $integration,
            organizationId: $integration->getOrganizationId(),
            providerType: ProviderType::from($integration->getProviderType()),
            providerRepoId: $command->providerRepoId,
            fullName: $command->fullName,
            name: $command->name,
            isPrivate: $command->isPrivate,
            htmlUrl: $command->htmlUrl,
            description: $command->description,
            defaultBranch: $command->defaultBranch,
        );

        $this->trackedRepositoryRepository->save($trackedRepository);

        return $trackedRepository;
    }
}
