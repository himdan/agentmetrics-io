<?php

declare(strict_types=1);

namespace App\Context\Integration\Domain;

class GithubProjectItem
{
    public function __construct(
        public readonly string $id,
        public readonly string $contentType,
        public readonly string $title,
        public readonly int $number,
        public readonly string $url,
        public readonly string $state,
        public readonly string $repoName,
    ) {
    }
}
