<?php

namespace App\Tests\Unit\Context\Identity\Application\Handler;

use App\Context\Identity\Application\Command\AddOrganizationMemberCommand;
use App\Context\Identity\Application\Command\Handler\AddOrganizationMemberHandler;
use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationMember;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationMemberRole;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use App\Context\Identity\Domain\User;
use App\Context\Identity\Domain\UserRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\UuidV7;

class AddOrganizationMemberHandlerTest extends TestCase
{
    private Organization $org;
    private User $user;

    protected function setUp(): void
    {
        $this->org = new Organization('Org');
        $this->user = new User('kc-1', 'user@test.com', 'User');
    }

    public function testAddMember(): void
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
            ->willReturn(null);

        $memberRepo->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(OrganizationMember::class));

        $handler = new AddOrganizationMemberHandler($orgRepo, $userRepo, $memberRepo);
        $command = new AddOrganizationMemberCommand($this->org->getId(), $this->user->getId(), 'viewer');

        $result = $handler->__invoke($command);

        $this->assertInstanceOf(OrganizationMember::class, $result);
        $this->assertSame(OrganizationMemberRole::Viewer, $result->getRole());
    }

    public function testThrowsOnDuplicateMember(): void
    {
        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $existingMember = new OrganizationMember($this->org, $this->user, OrganizationMemberRole::Viewer);

        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn($this->org);

        $userRepo->expects($this->once())
            ->method('findById')
            ->willReturn($this->user);

        $memberRepo->expects($this->once())
            ->method('findByOrganizationAndUser')
            ->willReturn($existingMember);

        $handler = new AddOrganizationMemberHandler($orgRepo, $userRepo, $memberRepo);
        $command = new AddOrganizationMemberCommand($this->org->getId(), $this->user->getId(), 'admin');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('already a member');

        $handler->__invoke($command);
    }

    public function testThrowsOnMissingOrganization(): void
    {
        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn(null);

        $handler = new AddOrganizationMemberHandler($orgRepo, $userRepo, $memberRepo);
        $command = new AddOrganizationMemberCommand(new UuidV7(), new UuidV7(), 'viewer');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Organization not found');

        $handler->__invoke($command);
    }
}
