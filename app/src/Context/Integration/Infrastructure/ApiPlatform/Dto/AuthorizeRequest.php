<?php

namespace App\Context\Integration\Infrastructure\ApiPlatform\Dto;

class AuthorizeRequest
{
    public string $organizationId = '';
    public ?string $integrationId = null;
}
