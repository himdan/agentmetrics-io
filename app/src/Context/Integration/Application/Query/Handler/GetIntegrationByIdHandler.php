<?php

namespace App\Context\Integration\Application\Query\Handler;

use App\Context\Integration\Application\Query\GetIntegrationByIdQuery;
use App\Context\Integration\Domain\Integration;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;

class GetIntegrationByIdHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
    ) {
    }

    public function __invoke(GetIntegrationByIdQuery $query): ?Integration
    {
        return $this->integrationRepository->findById($query->getId());
    }
}
