<?php

namespace App\Context\Identity\Application\Command;

use Symfony\Component\Uid\UuidV7;

class AddOrganizationMemberCommand
{
    public function __construct(
        private readonly UuidV7 $organizationId,
        private readonly UuidV7 $userId,
        private readonly string $role,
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

    public function getRole(): string
    {
        return $this->role;
    }
}
