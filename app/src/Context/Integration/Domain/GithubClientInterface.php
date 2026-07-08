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
}
