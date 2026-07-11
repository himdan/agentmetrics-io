<?php

declare(strict_types=1);

namespace App\Context\Integration\Application\Query;

use Symfony\Component\Uid\UuidV7;

class GetGithubProjectsQuery
{
    public function __construct(
        private readonly UuidV7 $integrationId,
        private readonly string $owner,
        private readonly string $repo,
    ) {
    }

    public function getIntegrationId(): UuidV7
    {
        return $this->integrationId;
    }

    public function getOwner(): string
    {
        return $this->owner;
    }

    public function getRepo(): string
    {
        return $this->repo;
    }
}
