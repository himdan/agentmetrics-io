<?php

namespace App\Context\Integration\Application\Query;

use Symfony\Component\Uid\UuidV7;

class GetGithubOrganizationReposQuery
{
    public function __construct(
        private readonly UuidV7 $integrationId,
        private readonly string $organizationName,
    ) {
    }

    public function getIntegrationId(): UuidV7
    {
        return $this->integrationId;
    }

    public function getOrganizationName(): string
    {
        return $this->organizationName;
    }
}
