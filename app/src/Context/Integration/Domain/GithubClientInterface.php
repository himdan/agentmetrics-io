<?php

namespace App\Context\Integration\Domain;

interface GithubClientInterface
{
    /**
     * @throws \RuntimeException
     */
    public function getUserProfile(string $accessToken): GithubUserProfile;

    /**
     * @return GithubOrganization[]
     *
     * @throws \RuntimeException
     */
    public function getOrganizations(string $accessToken): array;

    /**
     * @return GithubRepository[]
     *
     * @throws \RuntimeException
     */
    public function getPersonalRepos(string $accessToken, int $perPage = 50): array;

    /**
     * @return GithubRepository[]
     *
     * @throws \RuntimeException
     */
    public function getOrganizationRepos(string $accessToken, string $organizationName): array;

    /**
     * @param array<string, mixed> $variables
     *
     * @return array<string, mixed>
     *
     * @throws \RuntimeException
     */
    public function graphql(string $accessToken, string $query, array $variables = []): array;

    /**
     * @return GithubProject[]
     *
     * @throws \RuntimeException
     */
    public function getProjects(string $accessToken, string $owner, string $repo): array;

    /**
     * @return GithubProjectItem[]
     *
     * @throws \RuntimeException
     */
    public function getProjectItems(string $accessToken, string $projectNodeId, ?string $repoName = null): array;
}
