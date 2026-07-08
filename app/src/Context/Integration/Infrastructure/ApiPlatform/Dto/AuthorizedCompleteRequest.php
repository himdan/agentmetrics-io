<?php

namespace App\Context\Integration\Infrastructure\ApiPlatform\Dto;

class AuthorizedCompleteRequest
{
    public string $code;
    public string $state;
    public string $osid;
}
