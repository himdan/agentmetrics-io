<?php

namespace App\Tests\Integration\Context\Identity;

use App\Context\Identity\Application\Command\CreateOrganizationCommand;
use App\Context\Identity\Application\Command\Handler\CreateOrganizationHandler;
use App\Context\Identity\Application\Query\Handler\ListOrganizationsHandler;
use App\Context\Identity\Application\Query\ListOrganizationsQuery;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use App\Context\Identity\Domain\UserRepositoryInterface;
use App\Tests\Integration\IntegrationTestCase;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;

class OrganizationIntegrationTest extends IntegrationTestCase
{
    public function testCreateAndListOrganizations(): void
    {
        $orgRepo = self::getContainer()->get(OrganizationRepositoryInterface::class);
        $userRepo = self::getContainer()->get(UserRepositoryInterface::class);
        $memberRepo = self::getContainer()->get(OrganizationMemberRepositoryInterface::class);

        $handler = new CreateOrganizationHandler($orgRepo, $userRepo, $memberRepo);
        $command = new CreateOrganizationCommand('Test Org', 'kc-integration', 'test@test.com', 'Test');

        $org = $handler->__invoke($command);

        $this->assertSame('Test Org', $org->getName());
        $this->assertNotNull($org->getId());

        $listHandler = new ListOrganizationsHandler($orgRepo);
        $orgs = $listHandler->__invoke(new ListOrganizationsQuery());

        $this->assertCount(1, $orgs);
        $this->assertSame('Test Org', $orgs[0]->getName());

        $savedUser = $userRepo->findByKeycloakId('kc-integration');
        $this->assertNotNull($savedUser);
        $this->assertSame('test@test.com', $savedUser->getEmail());
    }

    public function testOrganizationNameIsUnique(): void
    {
        $orgRepo = self::getContainer()->get(OrganizationRepositoryInterface::class);
        $userRepo = self::getContainer()->get(UserRepositoryInterface::class);
        $memberRepo = self::getContainer()->get(OrganizationMemberRepositoryInterface::class);

        $handler = new CreateOrganizationHandler($orgRepo, $userRepo, $memberRepo);

        $handler->__invoke(new CreateOrganizationCommand('Unique', 'kc-u1', 'a@b.com', 'A'));

        $this->expectException(UniqueConstraintViolationException::class);
        $handler->__invoke(new CreateOrganizationCommand('Unique', 'kc-u2', 'b@b.com', 'B'));
    }
}
