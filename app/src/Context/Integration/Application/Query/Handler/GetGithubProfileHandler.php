<?php

namespace App\Context\Integration\Application\Query\Handler;

use App\Context\Integration\Application\Query\GetGithubProfileQuery;
use App\Context\Integration\Domain\GithubClientInterface;
use App\Context\Integration\Domain\GithubUserProfile;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;

class GetGithubProfileHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly GithubClientInterface $githubClient,
    ) {
    }

    public function __invoke(GetGithubProfileQuery $query): GithubUserProfile
    {
        $integration = $this->integrationRepository->findById($query->getIntegrationId());
        if (null === $integration) {
            throw new \RuntimeException('Integration not found.');
        }

        return $this->githubClient->getUserProfile($integration->getOAuthToken()->getToken());
    }
}
