<?php

namespace App\Tests\Unit\Context\Identity\Application\Handler;

use App\Context\Identity\Application\Command\Handler\RemoveOrganizationMemberHandler;
use App\Context\Identity\Application\Command\RemoveOrganizationMemberCommand;
use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationMember;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationMemberRole;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use App\Context\Identity\Domain\User;
use App\Context\Identity\Domain\UserRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\UuidV7;

class RemoveOrganizationMemberHandlerTest extends TestCase
{
    private Organization $org;
    private User $user;
    private OrganizationMember $member;

    protected function setUp(): void
    {
        $this->org = new Organization('Org');
        $this->user = new User('kc-1', 'user@test.com', 'User');
        $this->member = new OrganizationMember($this->org, $this->user, OrganizationMemberRole::Owner);
    }

    public function testRemoveMember(): void
    {
        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn($this->org);

        $userRepo->expects($this->once())
            ->method('findById')
            ->willReturn($this->user);

        $memberRepo->expects($this->once())
            ->method('findByOrganizationAndUser')
            ->willReturn($this->member);

        $memberRepo->expects($this->once())
            ->method('countOwnersByOrganization')
            ->willReturn(2);

        $memberRepo->expects($this->once())
            ->method('remove')
            ->with($this->member);

        $handler = new RemoveOrganizationMemberHandler($orgRepo, $userRepo, $memberRepo);
        $command = new RemoveOrganizationMemberCommand($this->org->getId(), $this->user->getId());

        $handler->__invoke($command);
    }

    public function testThrowsOnRemovingLastOwner(): void
    {
        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn($this->org);

        $userRepo->expects($this->once())
            ->method('findById')
            ->willReturn($this->user);

        $memberRepo->expects($this->once())
            ->method('findByOrganizationAndUser')
            ->willReturn($this->member);

        $memberRepo->expects($this->once())
            ->method('countOwnersByOrganization')
            ->willReturn(1);

        $memberRepo->expects($this->never())
            ->method('remove');

        $handler = new RemoveOrganizationMemberHandler($orgRepo, $userRepo, $memberRepo);
        $command = new RemoveOrganizationMemberCommand($this->org->getId(), $this->user->getId());

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('last owner');

        $handler->__invoke($command);
    }
}
