<?php

namespace App\Context\Integration\Application\Command;

use Symfony\Component\Uid\UuidV7;

class SaveTrackedRepositoryCommand
{
    public function __construct(
        public readonly UuidV7 $integrationId,
        public readonly string $providerRepoId,
        public readonly string $fullName,
        public readonly string $name,
        public readonly bool $isPrivate,
        public readonly string $htmlUrl,
        public readonly ?string $description,
        public readonly string $defaultBranch,
    ) {
    }
}
