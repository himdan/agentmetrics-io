<?php

namespace App\Context\Integration\Application\Query;

use Symfony\Component\Uid\UuidV7;

class GetGithubPersonalReposQuery
{
    public function __construct(
        private readonly UuidV7 $integrationId,
    ) {
    }

    public function getIntegrationId(): UuidV7
    {
        return $this->integrationId;
    }
}
