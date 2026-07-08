<?php

namespace App\Context\Integration\Infrastructure\Github;

use App\Context\Integration\Domain\GithubClientInterface;
use App\Context\Integration\Domain\GithubOrganization;
use App\Context\Integration\Domain\GithubRepository;
use App\Context\Integration\Domain\GithubUserProfile;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class GithubApiClient implements GithubClientInterface
{
    private const BASE_URL = 'https://api.github.com';

    public function __construct(
        private readonly HttpClientInterface $httpClient,
    ) {
    }

    public function getUserProfile(string $accessToken): GithubUserProfile
    {
        $data = $this->request('GET', '/user', $accessToken);

        return new GithubUserProfile(
            id: $data['id'],
            login: $data['login'],
            avatarUrl: $data['avatar_url'],
            name: $data['name'] ?? null,
            email: $data['email'] ?? null,
            company: $data['company'] ?? null,
            location: $data['location'] ?? null,
            bio: $data['bio'] ?? null,
            publicRepos: $data['public_repos'],
            publicGists: $data['public_gists'],
            followers: $data['followers'],
            following: $data['following'],
            createdAt: new \DateTimeImmutable($data['created_at']),
            updatedAt: new \DateTimeImmutable($data['updated_at']),
            privateGists: $data['private_gists'] ?? null,
            totalPrivateRepos: $data['total_private_repos'] ?? null,
            twoFactorAuthentication: $data['two_factor_authentication'] ?? null,
        );
    }

    /**
     * @return GithubOrganization[]
     */
    public function getOrganizations(string $accessToken): array
    {
        $data = $this->request('GET', '/user/orgs', $accessToken);

        return array_map(fn (array $org) => new GithubOrganization(
            id: $org['id'],
            login: $org['login'],
            avatarUrl: $org['avatar_url'],
        ), $data);
    }

    /**
     * @return GithubRepository[]
     */
    public function getPersonalRepos(string $accessToken, int $perPage = 50): array
    {
        $data = $this->request('GET', "/user/repos?per_page={$perPage}&type=owner", $accessToken);

        return array_map(fn (array $repo) => new GithubRepository(
            id: $repo['id'],
            fullName: $repo['full_name'],
            name: $repo['name'],
            private: $repo['private'],
            htmlUrl: $repo['html_url'],
            description: $repo['description'] ?? null,
            defaultBranch: $repo['default_branch'] ?? 'main',
        ), $data);
    }

    /**
     * @return GithubRepository[]
     */
    public function getOrganizationRepos(string $accessToken, string $organizationName): array
    {
        $data = $this->request('GET', "/orgs/{$organizationName}/repos?per_page=50", $accessToken);

        return array_map(fn (array $repo) => new GithubRepository(
            id: $repo['id'],
            fullName: $repo['full_name'],
            name: $repo['name'],
            private: $repo['private'],
            htmlUrl: $repo['html_url'],
            description: $repo['description'] ?? null,
            defaultBranch: $repo['default_branch'] ?? 'main',
        ), $data);
    }

    /**
     * @throws \RuntimeException
     */
    private function request(string $method, string $path, string $accessToken): mixed
    {
        try {
            $response = $this->httpClient->request($method, self::BASE_URL.$path, [
                'headers' => [
                    'Accept' => 'application/vnd.github+json',
                    'Authorization' => 'Bearer '.$accessToken,
                    'X-GitHub-Api-Version' => '2022-11-28',
                ],
            ]);

            return $response->toArray();
        } catch (JsonException $e) {
            throw new \RuntimeException('GitHub API returned an invalid response.', 0, $e);
        } catch (\Exception $e) {
            throw new \RuntimeException('GitHub API request failed: '.$e->getMessage(), 0, $e);
        }
    }
}
