<?php

namespace App\Context\Identity\Application\Command\Handler;

use App\Context\Identity\Application\Command\CreateOrganizationCommand;
use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationMember;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationMemberRole;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use App\Context\Identity\Domain\User;
use App\Context\Identity\Domain\UserRepositoryInterface;

class CreateOrganizationHandler
{
    public function __construct(
        private readonly OrganizationRepositoryInterface $organizationRepository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly OrganizationMemberRepositoryInterface $memberRepository,
    ) {
    }

    public function __invoke(CreateOrganizationCommand $command): Organization
    {
        $user = $this->userRepository->findByKeycloakId($command->getOwnerKeycloakId());

        if (null === $user) {
            $user = new User(
                $command->getOwnerKeycloakId(),
                $command->getOwnerEmail(),
                $command->getOwnerDisplayName(),
            );
            $this->userRepository->save($user);
        }

        $organization = new Organization($command->getName());
        $this->organizationRepository->save($organization);

        $member = new OrganizationMember($organization, $user, OrganizationMemberRole::Owner);
        $this->memberRepository->save($member);

        return $organization;
    }
}
