<?php

namespace App\Context\Identity\Application\Command\Handler;

use App\Context\Identity\Application\Command\RemoveOrganizationMemberCommand;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use App\Context\Identity\Domain\UserRepositoryInterface;

class RemoveOrganizationMemberHandler
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizationRepository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly OrganizationMemberRepositoryInterface $memberRepository,
    ) {
    }

    public function __invoke(RemoveOrganizationMemberCommand $command): void
    {
        $organization = $this->organizationRepository->findById($command->getOrganizationId());
        if (null === $organization) {
            throw new \RuntimeException('Organization not found');
        }

        $user = $this->userRepository->findById($command->getUserId());
        if (null === $user) {
            throw new \RuntimeException('User not found');
        }

        $member = $this->memberRepository->findByOrganizationAndUser($organization, $user);
        if (null === $member) {
            throw new \RuntimeException('User is not a member of this organization');
        }

        $ownersCount = $this->memberRepository->countOwnersByOrganization($organization);
        if ('owner' === $member->getRole()->value && $ownersCount <= 1) {
            throw new \RuntimeException('Cannot remove the last owner of the organization');
        }

        $this->memberRepository->remove($member);
    }
}
