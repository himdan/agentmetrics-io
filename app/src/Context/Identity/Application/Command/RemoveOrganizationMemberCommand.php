<?php

namespace App\Context\Identity\Application\Command;

use Symfony\Component\Uid\UuidV7;

class RemoveOrganizationMemberCommand
{
    public function __construct(
        private readonly UuidV7 $organizationId,
        private readonly UuidV7 $userId,
    ) {
    }

    public function getOrganizationId(): UuidV7
    {
        return $this->organizationId;
    }

    public function getUserId(): UuidV7
    {
        return $this->userId;
    }
}
