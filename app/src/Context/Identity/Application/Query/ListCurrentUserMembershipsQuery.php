<?php

namespace App\Context\Identity\Application\Query;

class ListCurrentUserMembershipsQuery
{
    public function __construct(
        private readonly string $keycloakId,
    ) {
    }

    public function getKeycloakId(): string
    {
        return $this->keycloakId;
    }
}
