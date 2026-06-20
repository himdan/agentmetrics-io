<?php

namespace App\Context\Identity\Domain;

use Symfony\Component\Uid\UuidV7;

class OrganizationMember
{
    private UuidV7 $id;
    private Organization $organization;
    private User $user;
    private OrganizationMemberRole $role;
    private \DateTimeImmutable $createdAt;

    public function __construct(Organization $organization, User $user, OrganizationMemberRole $role)
    {
        $this->id = new UuidV7();
        $this->organization = $organization;
        $this->user = $user;
        $this->role = $role;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): UuidV7
    {
        return $this->id;
    }

    public function getOrganization(): Organization
    {
        return $this->organization;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getRole(): OrganizationMemberRole
    {
        return $this->role;
    }

    public function changeRole(OrganizationMemberRole $role): void
    {
        $this->role = $role;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
