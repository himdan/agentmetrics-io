<?php

namespace App\Context\Integration\Application\Command;

use Symfony\Component\Uid\UuidV7;

class AuthorizeGitHubCommand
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
