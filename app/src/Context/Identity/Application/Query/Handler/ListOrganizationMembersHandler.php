<?php

namespace App\Context\Identity\Application\Query\Handler;

use App\Context\Identity\Application\Query\ListOrganizationMembersQuery;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;

class ListOrganizationMembersHandler
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizationRepository,
        private readonly OrganizationMemberRepositoryInterface $memberRepository,
    ) {
    }

    public function __invoke(ListOrganizationMembersQuery $query): array
    {
        $organization = $this->organizationRepository->findById($query->getOrganizationId());
        if (null === $organization) {
            throw new \RuntimeException('Organization not found');
        }

        return $this->memberRepository->findByOrganization($organization);
    }
}
