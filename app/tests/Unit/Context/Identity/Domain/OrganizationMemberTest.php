<?php

namespace App\Tests\Unit\Context\Identity\Domain;

use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationMember;
use App\Context\Identity\Domain\OrganizationMemberRole;
use App\Context\Identity\Domain\User;
use PHPUnit\Framework\TestCase;

class OrganizationMemberTest extends TestCase
{
    private Organization $org;
    private User $user;

    protected function setUp(): void
    {
        $this->org = new Organization('Test Org');
        $this->user = new User('kc-1', 'user@test.com', 'Test User');
    }

    public function testCreateAsOwner(): void
    {
        $member = new OrganizationMember($this->org, $this->user, OrganizationMemberRole::Owner);

        $this->assertNotNull($member->getId());
        $this->assertSame($this->org, $member->getOrganization());
        $this->assertSame($this->user, $member->getUser());
        $this->assertSame(OrganizationMemberRole::Owner, $member->getRole());
        $this->assertInstanceOf(\DateTimeImmutable::class, $member->getCreatedAt());
    }

    public function testCreateAsViewer(): void
    {
        $member = new OrganizationMember($this->org, $this->user, OrganizationMemberRole::Viewer);

        $this->assertSame(OrganizationMemberRole::Viewer, $member->getRole());
    }

    public function testRoleCanBeChanged(): void
    {
        $member = new OrganizationMember($this->org, $this->user, OrganizationMemberRole::Viewer);
        $member->changeRole(OrganizationMemberRole::Admin);

        $this->assertSame(OrganizationMemberRole::Admin, $member->getRole());
    }

    public function testRoleEnumValues(): void
    {
        $this->assertSame('owner', OrganizationMemberRole::Owner->value);
        $this->assertSame('admin', OrganizationMemberRole::Admin->value);
        $this->assertSame('viewer', OrganizationMemberRole::Viewer->value);
    }
}
