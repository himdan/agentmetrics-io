<?php

declare(strict_types=1);

namespace App\Context\Integration\Application\Command;

use Symfony\Component\Uid\UuidV7;

class DeleteTrackedProjectCommand
{
    public function __construct(
        public readonly UuidV7 $integrationId,
        public readonly string $providerProjectId,
    ) {
    }
}
