<?php

namespace App\Context\Integration\Application\Query;

use Symfony\Component\Uid\UuidV7;

class GetIntegrationByIdQuery
{
    public function __construct(
        private readonly UuidV7 $id,
    ) {
    }

    public function getId(): UuidV7
    {
        return $this->id;
    }
}
