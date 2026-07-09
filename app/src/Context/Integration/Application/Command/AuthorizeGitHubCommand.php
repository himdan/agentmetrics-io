<?php

namespace App\Context\Integration\Application\Command;

use Symfony\Component\Uid\UuidV7;

class AuthorizeGitHubCommand
{
    public function __construct(
        private readonly UuidV7 $organizationId,
        private readonly ?UuidV7 $integrationId = null,
    ) {
    }

    public function getOrganizationId(): UuidV7
    {
        return $this->organizationId;
    }

    public function getIntegrationId(): ?UuidV7
    {
        return $this->integrationId;
    }
}
