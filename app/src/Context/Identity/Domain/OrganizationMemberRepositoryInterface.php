<?php

namespace App\Context\Identity\Domain;

use Symfony\Component\Uid\UuidV7;

interface OrganizationMemberRepositoryInterface
{
    public function save(OrganizationMember $member): void;

    public function findById(UuidV7 $id): ?OrganizationMember;

    public function findByOrganization(Organization $organization): array;

    public function findByUser(User $user): array;

    public function findByOrganizationAndUser(Organization $organization, User $user): ?OrganizationMember;

    public function remove(OrganizationMember $member): void;

    public function countByOrganization(Organization $organization): int;

    public function countOwnersByOrganization(Organization $organization): int;
}
