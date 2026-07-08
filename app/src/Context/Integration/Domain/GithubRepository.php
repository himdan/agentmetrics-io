<?php

namespace App\Context\Integration\Domain;

class GithubRepository
{
    public function __construct(
        public readonly int $id,
        public readonly string $fullName,
        public readonly string $name,
        public readonly bool $private,
        public readonly string $htmlUrl,
        public readonly ?string $description,
        public readonly string $defaultBranch,
        public bool $isTracked = false,
    ) {
    }
}
