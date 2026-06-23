<?php

namespace App\Context\Identity\Application\Query\Handler;

use App\Context\Identity\Application\Query\GetOrganizationQuery;
use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;

class GetOrganizationHandler
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizationRepository,
    ) {
    }

    public function __invoke(GetOrganizationQuery $query): ?Organization
    {
        return $this->organizationRepository->findById($query->getOrganizationId());
    }
}
