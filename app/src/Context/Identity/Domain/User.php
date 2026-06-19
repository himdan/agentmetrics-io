<?php

namespace App\Context\Identity\Domain;

use Symfony\Component\Uid\UuidV7;

class User
{
    private UuidV7 $id;
    private string $keycloakId;
    private string $email;
    private string $displayName;
    private \DateTimeImmutable $createdAt;

    public function __construct(string $keycloakId, string $email, string $displayName)
    {
        $this->id = new UuidV7();
        $this->keycloakId = $keycloakId;
        $this->email = $email;
        $this->displayName = $displayName;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): UuidV7
    {
        return $this->id;
    }

    public function getKeycloakId(): string
    {
        return $this->keycloakId;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updateProfile(string $email, string $displayName): void
    {
        $this->email = $email;
        $this->displayName = $displayName;
    }
}
