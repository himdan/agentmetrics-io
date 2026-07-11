<?php

declare(strict_types=1);

namespace App\Context\Integration\Application\Query\Handler;

use App\Context\Integration\Application\Query\GetGithubProjectsQuery;
use App\Context\Integration\Domain\GithubClientInterface;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;
use App\Context\Integration\Domain\TrackedProjectRepositoryInterface;

class GetGithubProjectsHandler
{
    public function __construct(
        private readonly IntegrationRepositoryInterface $integrationRepository,
        private readonly GithubClientInterface $githubClient,
        private readonly TrackedProjectRepositoryInterface $trackedProjectRepository,
    ) {
    }

    public function __invoke(GetGithubProjectsQuery $query): array
    {
        $integration = $this->integrationRepository->findById($query->getIntegrationId());
        if (null === $integration) {
            throw new \RuntimeException('Integration not found.');
        }

        $projects = $this->githubClient->getProjects(
            $integration->getOAuthToken()->getToken(),
            $query->getOwner(),
            $query->getRepo(),
        );

        $trackedSet = $this->loadTrackedProjectIdSet($query->getIntegrationId());

        foreach ($projects as $project) {
            if (isset($trackedSet[$project->id])) {
                $project->isTracked = true;
            }
        }

        return $projects;
    }

    /**
     * @return array<string, true>
     */
    private function loadTrackedProjectIdSet(\Symfony\Component\Uid\UuidV7 $integrationId): array
    {
        $tracked = $this->trackedProjectRepository->findByIntegration($integrationId);

        $set = [];
        foreach ($tracked as $tp) {
            $set[$tp->getProviderProjectId()] = true;
        }

        return $set;
    }
}
