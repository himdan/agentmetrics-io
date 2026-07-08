<?php

namespace App\Context\Integration\Application\Query\Handler;

use App\Context\Integration\Application\Query\ListIntegrationsQuery;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;

class ListIntegrationsHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
    ) {
    }

    public function __invoke(ListIntegrationsQuery $query): array
    {
        return $this->integrationRepository->findByOrganization($query->getOrganizationId());
    }
}
