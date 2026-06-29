<?php

namespace App\Context\Integration\Application\Query\Handler;

use App\Context\Integration\Application\Query\GetGithubOrganizationsQuery;
use App\Context\Integration\Domain\GithubClientInterface;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;

class GetGithubOrganizationsHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly GithubClientInterface $githubClient,
    ) {
    }

    public function __invoke(GetGithubOrganizationsQuery $query): array
    {
        $integration = $this->integrationRepository->findById($query->getIntegrationId());
        if (null === $integration) {
            throw new \RuntimeException('Integration not found.');
        }

        return $this->githubClient->getOrganizations($integration->getOAuthToken()->getToken());
    }
}
