<?php

namespace App\Context\Identity\Application\Command;

class CreateOrganizationCommand
{
    public function __construct(
        private readonly string $name,
        private readonly string $ownerKeycloakId,
        private readonly string $ownerEmail,
        private readonly string $ownerDisplayName,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getOwnerKeycloakId(): string
    {
        return $this->ownerKeycloakId;
    }

    public function getOwnerEmail(): string
    {
        return $this->ownerEmail;
    }

    public function getOwnerDisplayName(): string
    {
        return $this->ownerDisplayName;
    }
}
