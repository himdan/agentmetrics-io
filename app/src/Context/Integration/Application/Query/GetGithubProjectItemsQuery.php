<?php

declare(strict_types=1);

namespace App\Context\Integration\Application\Query;

use Symfony\Component\Uid\UuidV7;

class GetGithubProjectItemsQuery
{
    public function __construct(
        private readonly UuidV7 $integrationId,
        private readonly string $projectNodeId,
        private readonly ?string $repoName = null,
    ) {
    }

    public function getIntegrationId(): UuidV7
    {
        return $this->integrationId;
    }

    public function getProjectNodeId(): string
    {
        return $this->projectNodeId;
    }

    public function getRepoName(): ?string
    {
        return $this->repoName;
    }
}
