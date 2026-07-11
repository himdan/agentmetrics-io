<?php

declare(strict_types=1);

namespace App\Context\Integration\Application\Query\Handler;

use App\Context\Integration\Application\Query\GetGithubProjectItemsQuery;
use App\Context\Integration\Domain\GithubClientInterface;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;

class GetGithubProjectItemsHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly GithubClientInterface $githubClient,
    ) {
    }

    public function __invoke(GetGithubProjectItemsQuery $query): array
    {
        $integration = $this->integrationRepository->findById($query->getIntegrationId());
        if (null === $integration) {
            throw new \RuntimeException('Integration not found.');
        }

        return $this->githubClient->getProjectItems(
            $integration->getOAuthToken()->getToken(),
            $query->getProjectNodeId(),
            $query->getRepoName(),
        );
    }
}
