<?php

namespace App\Context\Identity\Application\Query\Handler;

use App\Context\Identity\Application\Query\ListOrganizationsQuery;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;

class ListOrganizationsHandler
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizationRepository,
    ) {
    }

    public function __invoke(ListOrganizationsQuery $query): array
    {
        return $this->organizationRepository->findAll();
    }
}
