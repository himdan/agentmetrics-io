<?php

namespace App\Tests\Unit\Context\Identity\Application\Handler;

use App\Context\Identity\Application\Command\CreateOrganizationCommand;
use App\Context\Identity\Application\Command\Handler\CreateOrganizationHandler;
use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationMember;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use App\Context\Identity\Domain\User;
use App\Context\Identity\Domain\UserRepositoryInterface;
use PHPUnit\Framework\TestCase;

class CreateOrganizationHandlerTest extends TestCase
{
    public function testCreateWithExistingUser(): void
    {
        $user = new User('kc-1', 'user@test.com', 'User');
        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $userRepo->expects($this->once())
            ->method('findByKeycloakId')
            ->with('kc-1')
            ->willReturn($user);

        $orgRepo->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Organization::class));

        $memberRepo->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(OrganizationMember::class));

        $handler = new CreateOrganizationHandler($orgRepo, $userRepo, $memberRepo);
        $command = new CreateOrganizationCommand('Acme', 'kc-1', 'user@test.com', 'User');

        $result = $handler->__invoke($command);

        $this->assertInstanceOf(Organization::class, $result);
        $this->assertSame('Acme', $result->getName());
    }

    public function testCreateCreatesNewUser(): void
    {
        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $userRepo = $this->createMock(UserRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $userRepo->expects($this->once())
            ->method('findByKeycloakId')
            ->with('kc-new')
            ->willReturn(null);

        $userRepo->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(User::class));

        $orgRepo->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Organization::class));

        $memberRepo->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(OrganizationMember::class));

        $handler = new CreateOrganizationHandler($orgRepo, $userRepo, $memberRepo);
        $command = new CreateOrganizationCommand('Startup', 'kc-new', 'new@test.com', 'New');

        $result = $handler->__invoke($command);

        $this->assertInstanceOf(Organization::class, $result);
        $this->assertSame('Startup', $result->getName());
    }
}
