<?php

namespace App\Tests\Unit\Context\Identity\Application\Handler;

use App\Context\Identity\Application\Query\GetOrganizationQuery;
use App\Context\Identity\Application\Query\Handler\GetOrganizationHandler;
use App\Context\Identity\Application\Query\Handler\ListOrganizationMembersHandler;
use App\Context\Identity\Application\Query\Handler\ListOrganizationsHandler;
use App\Context\Identity\Application\Query\ListOrganizationMembersQuery;
use App\Context\Identity\Application\Query\ListOrganizationsQuery;
use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationMember;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationMemberRole;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use App\Context\Identity\Domain\User;
use App\Context\Identity\Domain\UserRepositoryInterface;
use PHPUnit\Framework\TestCase;

class QueryHandlerTest extends TestCase
{
    public function testGetOrganizationReturnsOrg(): void
    {
        $org = new Organization('Org');
        $repo = $this->createMock(OrganizationRepositoryInterface::class);
        $repo->expects($this->once())
            ->method('findById')
            ->willReturn($org);

        $handler = new GetOrganizationHandler($repo);
        $result = $handler->__invoke(new GetOrganizationQuery($org->getId()));

        $this->assertSame($org, $result);
    }

    public function testGetOrganizationReturnsNull(): void
    {
        $repo = $this->createMock(OrganizationRepositoryInterface::class);
        $repo->expects($this->once())
            ->method('findById')
            ->willReturn(null);

        $handler = new GetOrganizationHandler($repo);
        $result = $handler->__invoke(new GetOrganizationQuery(new \Symfony\Component\Uid\UuidV7()));

        $this->assertNull($result);
    }

    public function testListOrganizations(): void
    {
        $orgs = [new Organization('A'), new Organization('B')];
        $repo = $this->createMock(OrganizationRepositoryInterface::class);
        $repo->expects($this->once())
            ->method('findAll')
            ->willReturn($orgs);

        $handler = new ListOrganizationsHandler($repo);
        $result = $handler->__invoke(new ListOrganizationsQuery());

        $this->assertCount(2, $result);
    }

    public function testListOrganizationMembers(): void
    {
        $org = new Organization('Org');
        $user = new User('kc-1', 'u@t.com', 'U');
        $members = [new OrganizationMember($org, $user, OrganizationMemberRole::Viewer)];

        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn($org);

        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);
        $memberRepo->expects($this->once())
            ->method('findByOrganization')
            ->willReturn($members);

        $handler = new ListOrganizationMembersHandler($orgRepo, $memberRepo);
        $result = $handler->__invoke(new ListOrganizationMembersQuery($org->getId()));

        $this->assertCount(1, $result);
    }
}
