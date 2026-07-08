<?php

namespace App\Shared\Infrastructure\Security;

use Symfony\Component\Security\Core\User\UserInterface;

class KeycloakUser implements UserInterface
{
    public function __construct(
        private readonly string $keycloakId,
        private readonly string $email,
        private readonly array $roles = [],
    ) {
    }

    public function getUserIdentifier(): string
    {
        return $this->keycloakId;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
