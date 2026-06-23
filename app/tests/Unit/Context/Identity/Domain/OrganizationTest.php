<?php

namespace App\Tests\Unit\Context\Identity\Domain;

use App\Context\Identity\Domain\Organization;
use PHPUnit\Framework\TestCase;

class OrganizationTest extends TestCase
{
    public function testCreate(): void
    {
        $org = new Organization('Acme Corp');

        $this->assertNotNull($org->getId());
        $this->assertSame('Acme Corp', $org->getName());
        $this->assertInstanceOf(\DateTimeImmutable::class, $org->getCreatedAt());
        $this->assertInstanceOf(\DateTimeImmutable::class, $org->getUpdatedAt());
    }

    public function testRename(): void
    {
        $org = new Organization('Old Name');
        $this->assertSame('Old Name', $org->getName());

        $org->rename('New Name');
        $this->assertSame('New Name', $org->getName());
    }

    public function testUpdateAtChangesOnRename(): void
    {
        $org = new Organization('Name');
        $originalUpdatedAt = $org->getUpdatedAt();

        usleep(1000);
        $org->rename('Updated Name');

        $this->assertGreaterThan($originalUpdatedAt, $org->getUpdatedAt());
    }
}
