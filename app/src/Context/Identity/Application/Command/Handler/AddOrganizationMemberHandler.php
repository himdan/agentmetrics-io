<?php

namespace App\Context\Identity\Application\Command\Handler;

use App\Context\Identity\Application\Command\AddOrganizationMemberCommand;
use App\Context\Identity\Domain\OrganizationMember;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationMemberRole;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use App\Context\Identity\Domain\UserRepositoryInterface;

class AddOrganizationMemberHandler
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizationRepository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly OrganizationMemberRepositoryInterface $memberRepository,
    ) {
    }

    public function __invoke(AddOrganizationMemberCommand $command): OrganizationMember
    {
        $organization = $this->organizationRepository->findById($command->getOrganizationId());
        if (null === $organization) {
            throw new \RuntimeException('Organization not found');
        }

        $user = $this->userRepository->findById($command->getUserId());
        if (null === $user) {
            throw new \RuntimeException('User not found');
        }

        $existing = $this->memberRepository->findByOrganizationAndUser($organization, $user);
        if (null !== $existing) {
            throw new \RuntimeException('User is already a member of this organization');
        }

        $role = OrganizationMemberRole::from($command->getRole());

        $member = new OrganizationMember($organization, $user, $role);
        $this->memberRepository->save($member);

        return $member;
    }
}
