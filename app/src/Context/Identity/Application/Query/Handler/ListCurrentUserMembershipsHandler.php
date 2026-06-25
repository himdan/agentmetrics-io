<?php

namespace App\Context\Identity\Application\Query\Handler;

use App\Context\Identity\Application\Query\ListCurrentUserMembershipsQuery;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\UserRepositoryInterface;

class ListCurrentUserMembershipsHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly OrganizationMemberRepositoryInterface $memberRepository,
    ) {
    }

    public function __invoke(ListCurrentUserMembershipsQuery $query): array
    {
        $user = $this->userRepository->findByKeycloakId($query->getKeycloakId());
        if (null === $user) {
            return [];
        }

        return $this->memberRepository->findByUser($user);
    }
}
