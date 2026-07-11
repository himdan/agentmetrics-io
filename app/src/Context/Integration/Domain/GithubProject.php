<?php

declare(strict_types=1);

namespace App\Context\Integration\Domain;

class GithubProject
{
    public bool $isTracked = false;

    public function __construct(
        public readonly string $id,
        public readonly int $number,
        public readonly string $title,
        public readonly ?string $shortDescription,
        public readonly bool $closed,
        public readonly string $url,
        public readonly string $updatedAt,
    ) {
    }
}
