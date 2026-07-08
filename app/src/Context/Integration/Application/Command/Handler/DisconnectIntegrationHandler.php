<?php

namespace App\Context\Integration\Application\Command\Handler;

use App\Context\Integration\Application\Command\DisconnectIntegrationCommand;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;

class DisconnectIntegrationHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
    ) {
    }

    public function __invoke(DisconnectIntegrationCommand $command): void
    {
        $integration = $this->integrationRepository->findById($command->getIntegrationId());

        if (null === $integration) {
            throw new \RuntimeException('Integration not found.');
        }

        $integration->disconnect();
        $this->integrationRepository->remove($integration);
    }
}
