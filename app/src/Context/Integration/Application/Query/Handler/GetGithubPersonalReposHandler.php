<?php

namespace App\Context\Integration\Application\Query\Handler;

use App\Context\Integration\Application\Query\GetGithubPersonalReposQuery;
use App\Context\Integration\Domain\GithubClientInterface;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;
use App\Context\Integration\Domain\TrackedRepositoryRepositoryInterface;

class GetGithubPersonalReposHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly GithubClientInterface $githubClient,
        private readonly TrackedRepositoryRepositoryInterface $trackedRepositoryRepository,
    ) {
    }

    public function __invoke(GetGithubPersonalReposQuery $query): array
    {
        $integration = $this->integrationRepository->findById($query->getIntegrationId());
        if (null === $integration) {
            throw new \RuntimeException('Integration not found.');
        }

        $repos = $this->githubClient->getPersonalRepos($integration->getOAuthToken()->getToken());

        $trackedSet = $this->loadTrackedRepoIdSet($query->getIntegrationId());

        foreach ($repos as $repo) {
            if (isset($trackedSet[(string) $repo->id])) {
                $repo->isTracked = true;
            }
        }

        return $repos;
    }

    /**
     * @return array<string, true>
     */
    private function loadTrackedRepoIdSet(\Symfony\Component\Uid\UuidV7 $integrationId): array
    {
        $trackedRepos = $this->trackedRepositoryRepository->findByIntegration($integrationId);

        $set = [];
        foreach ($trackedRepos as $tr) {
            $set[$tr->getProviderRepoId()] = true;
        }

        return $set;
    }
}
