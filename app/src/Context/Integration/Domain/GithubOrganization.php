<?php

namespace App\Context\Integration\Domain;

class GithubOrganization
{
    public function __construct(
        public readonly int $id,
        public readonly string $login,
        public readonly string $avatarUrl,
    ) {
    }
}
