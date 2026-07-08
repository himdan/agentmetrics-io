<?php

namespace App\Context\Integration\Infrastructure\ApiPlatform\Dto;

class SaveTrackedRepositoryRequest
{
    public string $providerRepoId = '';
    public string $fullName = '';
    public string $name = '';
    public bool $isPrivate = false;
    public string $htmlUrl = '';
    public ?string $description = null;
    public string $defaultBranch = 'main';
}
