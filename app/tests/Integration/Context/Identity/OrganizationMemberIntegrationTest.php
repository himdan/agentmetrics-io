<?php

namespace App\Tests\Integration\Context\Identity;

use App\Context\Identity\Application\Command\AddOrganizationMemberCommand;
use App\Context\Identity\Application\Command\CreateOrganizationCommand;
use App\Context\Identity\Application\Command\Handler\AddOrganizationMemberHandler;
use App\Context\Identity\Application\Command\Handler\CreateOrganizationHandler;
use App\Context\Identity\Application\Command\Handler\RemoveOrganizationMemberHandler;
use App\Context\Identity\Application\Command\RemoveOrganizationMemberCommand;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationMemberRole;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use App\Context\Identity\Domain\UserRepositoryInterface;
use App\Tests\Integration\IntegrationTestCase;

class OrganizationMemberIntegrationTest extends IntegrationTestCase
{
    public function testAddAndRemoveMember(): void
    {
        $container = self::getContainer();
        $orgRepo = $container->get(OrganizationRepositoryInterface::class);
        $userRepo = $container->get(UserRepositoryInterface::class);
        $memberRepo = $container->get(OrganizationMemberRepositoryInterface::class);

        $creator = new CreateOrganizationHandler($orgRepo, $userRepo, $memberRepo);
        $org = $creator->__invoke(new CreateOrganizationCommand('MemberTest', 'kc-owner', 'o@t.com', 'Owner'));
        $orgId = $org->getId();

        $ownerUserId = $userRepo->findByKeycloakId('kc-owner')->getId();

        $adder = new AddOrganizationMemberHandler($orgRepo, $userRepo, $memberRepo);
        $viewerUser = new \App\Context\Identity\Domain\User('kc-viewer', 'v@t.com', 'Viewer');
        $userRepo->save($viewerUser);

        $member = $adder->__invoke(new AddOrganizationMemberCommand($orgId, $viewerUser->getId(), 'viewer'));
        $this->assertSame(OrganizationMemberRole::Viewer, $member->getRole());

        $members = $memberRepo->findByOrganization($org);
        $this->assertCount(2, $members);

        $remover = new RemoveOrganizationMemberHandler($orgRepo, $userRepo, $memberRepo);
        $remover->__invoke(new RemoveOrganizationMemberCommand($orgId, $viewerUser->getId()));

        $members = $memberRepo->findByOrganization($org);
        $this->assertCount(1, $members);
    }

    public function testCannotRemoveLastOwner(): void
    {
        $container = self::getContainer();
        $orgRepo = $container->get(OrganizationRepositoryInterface::class);
        $userRepo = $container->get(UserRepositoryInterface::class);
        $memberRepo = $container->get(OrganizationMemberRepositoryInterface::class);

        $creator = new CreateOrganizationHandler($orgRepo, $userRepo, $memberRepo);
        $org = $creator->__invoke(new CreateOrganizationCommand('LastOwner', 'kc-last', 'l@t.com', 'Last'));
        $ownerUser = $userRepo->findByKeycloakId('kc-last');

        $remover = new RemoveOrganizationMemberHandler($orgRepo, $userRepo, $memberRepo);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('last owner');

        $remover->__invoke(new RemoveOrganizationMemberCommand($org->getId(), $ownerUser->getId()));
    }
}
