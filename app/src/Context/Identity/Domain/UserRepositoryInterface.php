<?php

namespace App\Context\Identity\Domain;

use Symfony\Component\Uid\UuidV7;

interface UserRepositoryInterface
{
    public function save(User $user): void;

    public function findById(UuidV7 $id): ?User;

    public function findByKeycloakId(string $keycloakId): ?User;

    public function findAll(): array;
}
