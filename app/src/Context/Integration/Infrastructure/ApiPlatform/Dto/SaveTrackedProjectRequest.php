<?php

declare(strict_types=1);

namespace App\Context\Integration\Infrastructure\ApiPlatform\Dto;

class SaveTrackedProjectRequest
{
    public string $providerProjectId = '';
    public string $title = '';
}
