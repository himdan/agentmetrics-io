<?php

namespace App\Context\Identity\Domain;

use Symfony\Component\Uid\UuidV7;

interface OrganizationRepositoryInterface
{
    public function save(Organization $organization): void;

    public function findById(UuidV7 $id): ?Organization;

    public function findAll(): array;

    public function delete(Organization $organization): void;

    public function count(): int;
}
