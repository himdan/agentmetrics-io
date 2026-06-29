<?php

namespace App\Context\Integration\Application\Query\Handler;

use App\Context\Integration\Application\Query\GetGithubPersonalReposQuery;
use App\Context\Integration\Domain\GithubClientInterface;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;

class GetGithubPersonalReposHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly GithubClientInterface $githubClient,
    ) {
    }

    public function __invoke(GetGithubPersonalReposQuery $query): array
    {
        $integration = $this->integrationRepository->findById($query->getIntegrationId());
        if (null === $integration) {
            throw new \RuntimeException('Integration not found.');
        }

        return $this->githubClient->getPersonalRepos($integration->getOAuthToken()->getToken());
    }
}
