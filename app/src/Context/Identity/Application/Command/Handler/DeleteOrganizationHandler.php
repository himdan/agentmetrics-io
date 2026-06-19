<?php

namespace App\Context\Identity\Application\Command\Handler;

use App\Context\Identity\Application\Command\DeleteOrganizationCommand;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;

class DeleteOrganizationHandler
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizationRepository,
        private readonly OrganizationMemberRepositoryInterface $memberRepository,
    ) {
    }

    public function __invoke(DeleteOrganizationCommand $command): void
    {
        $organization = $this->organizationRepository->findById($command->getOrganizationId());
        if (null === $organization) {
            throw new \RuntimeException('Organization not found');
        }

        $memberCount = $this->memberRepository->countByOrganization($organization);
        if ($memberCount > 0) {
            throw new \RuntimeException('Cannot delete organization with active members');
        }

        $this->organizationRepository->delete($organization);
    }
}
