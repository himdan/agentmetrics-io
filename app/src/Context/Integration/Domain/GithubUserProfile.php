<?php

namespace App\Context\Integration\Domain;

class GithubUserProfile
{
    public function __construct(
        public readonly int $id,
        public readonly string $login,
        public readonly string $avatarUrl,
        public readonly ?string $name,
        public readonly ?string $email,
        public readonly ?string $company,
        public readonly ?string $location,
        public readonly ?string $bio,
        public readonly int $publicRepos,
        public readonly int $publicGists,
        public readonly int $followers,
        public readonly int $following,
        public readonly \DateTimeImmutable $createdAt,
        public readonly \DateTimeImmutable $updatedAt,
        public readonly ?int $privateGists = null,
        public readonly ?int $totalPrivateRepos = null,
        public readonly ?bool $twoFactorAuthentication = null,
    ) {
    }
}
