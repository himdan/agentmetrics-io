<?php

namespace App\Context\Integration\Application\Query\Handler;

use App\Context\Integration\Application\Query\GetGithubOrganizationReposQuery;
use App\Context\Integration\Domain\GithubClientInterface;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;

class GetGithubOrganizationReposHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly GithubClientInterface $githubClient,
    ) {
    }

    public function __invoke(GetGithubOrganizationReposQuery $query): array
    {
        $integration = $this->integrationRepository->findById($query->getIntegrationId());
        if (null === $integration) {
            throw new \RuntimeException('Integration not found.');
        }

        return $this->githubClient->getOrganizationRepos(
            $integration->getOAuthToken()->getToken(),
            $query->getOrganizationName(),
        );
    }
}
