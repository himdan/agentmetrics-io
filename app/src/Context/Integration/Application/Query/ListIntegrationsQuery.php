<?php

namespace App\Context\Integration\Application\Query;

use Symfony\Component\Uid\UuidV7;

class ListIntegrationsQuery
{
    public function __construct(
        private readonly UuidV7 $organizationId,
    ) {
    }

    public function getOrganizationId(): UuidV7
    {
        return $this->organizationId;
    }
}
