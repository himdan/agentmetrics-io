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
    public function testDeleteEmptyOrg(): void
    {
        $org = new Organization('Org');

        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn($org);

        $memberRepo->expects($this->once())
            ->method('countByOrganization')
            ->willReturn(0);

        $orgRepo->expects($this->once())
            ->method('delete')
            ->with($org);

        $handler = new DeleteOrganizationHandler($orgRepo, $memberRepo);
        $command = new DeleteOrganizationCommand($org->getId());

        $handler->__invoke($command);
    }

    public function testThrowsOnNonEmptyOrg(): void
    {
        $org = new Organization('Org');

        $orgRepo = $this->createMock(OrganizationRepositoryInterface::class);
        $memberRepo = $this->createMock(OrganizationMemberRepositoryInterface::class);

        $orgRepo->expects($this->once())
            ->method('findById')
            ->willReturn($org);

        $memberRepo->expects($this->once())
            ->method('countByOrganization')
            ->willReturn(1);

        $orgRepo->expects($this->never())
            ->method('delete');

        $handler = new DeleteOrganizationHandler($orgRepo, $memberRepo);
        $command = new DeleteOrganizationCommand($org->getId());

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('active members');

        $handler->__invoke($command);
    }
}
