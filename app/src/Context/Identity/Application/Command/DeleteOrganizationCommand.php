<?php

namespace App\Context\Identity\Application\Command;

use Symfony\Component\Uid\UuidV7;

class DeleteOrganizationCommand
{
    public function __construct(
        private readonly UuidV7 $organizationId,
    ) {
    }

    public function getOrganizationId(): UuidV7
    {
        return $this->organizationId;
    }
}
