<?php

namespace App\Context\Integration\Application\Command;

class CompleteGitHubOAuthCommand
{
    public function __construct(
        private readonly string $code,
        private readonly string $state,
        private readonly string $osid,
    ) {
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function getOsid(): string
    {
        return $this->osid;
    }
}
