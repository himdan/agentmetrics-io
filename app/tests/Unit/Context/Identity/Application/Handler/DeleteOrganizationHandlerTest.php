<?php

namespace App\Tests\Unit\Context\Identity\Application\Handler;

use App\Context\Identity\Application\Command\DeleteOrganizationCommand;
use App\Context\Identity\Application\Command\Handler\DeleteOrganizationHandler;
use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\UuidV7;

class DeleteOrganizationHandlerTest extends TestCase
{
    public function testDeleteCascadesMembers(): void
    {
        $org = new Organization('Org');
        $member = $this->createMock(\App\Context\Identity\Domain\OrganizationMember::class);

        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn($org);

        $memberRepo->expects($this->once())
            ->method('findByOrganization')
            ->willReturn([$member]);

        $memberRepo->expects($this->once())
            ->method('remove')
            ->with($member);

        $orgRepo->expects($this->once())
            ->method('delete')
            ->with($org);

        $handler = new DeleteOrganizationHandler($orgRepo, $memberRepo);
        $command = new DeleteOrganizationCommand($org->getId());

        $handler->__invoke($command);
    }

    public function testDeleteNoMembers(): void
    {
        $org = new Organization('Org');

        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn($org);

        $memberRepo->expects($this->once())
            ->method('findByOrganization')
            ->willReturn([]);

        $memberRepo->expects($this->never())
            ->method('remove');

        $orgRepo->expects($this->once())
            ->method('delete')
            ->with($org);

        $handler = new DeleteOrganizationHandler($orgRepo, $memberRepo);
        $command = new DeleteOrganizationCommand($org->getId());

        $handler->__invoke($command);
    }

    public function testThrowsOnNonExistentOrg(): void
    {
        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn(null);

        $orgRepo->expects($this->never())
            ->method('delete');

        $handler = new DeleteOrganizationHandler($orgRepo, $memberRepo);
        $command = new DeleteOrganizationCommand(new UuidV7());

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Organization not found');

        $handler->__invoke($command);
    }
}
