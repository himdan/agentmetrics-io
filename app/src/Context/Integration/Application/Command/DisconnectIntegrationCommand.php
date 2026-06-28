<?php

namespace App\Context\Integration\Application\Command;

use Symfony\Component\Uid\UuidV7;

class DisconnectIntegrationCommand
{
    public function __construct(
        private readonly UuidV7 $integrationId,
    ) {
    }

    public function getIntegrationId(): UuidV7
    {
        return $this->integrationId;
    }
}
