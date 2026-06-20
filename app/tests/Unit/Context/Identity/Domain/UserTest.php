<?php

namespace App\Tests\Unit\Context\Identity\Domain;

use App\Context\Identity\Domain\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function testCreate(): void
    {
        $user = new User('kc-123', 'user@example.com', 'John Doe');

        $this->assertNotNull($user->getId());
        $this->assertSame('kc-123', $user->getKeycloakId());
        $this->assertSame('user@example.com', $user->getEmail());
        $this->assertSame('John Doe', $user->getDisplayName());
        $this->assertInstanceOf(\DateTimeImmutable::class, $user->getCreatedAt());
    }

    public function testUpdateProfile(): void
    {
        $user = new User('kc-123', 'old@example.com', 'Old Name');
        $user->updateProfile('new@example.com', 'New Name');

        $this->assertSame('new@example.com', $user->getEmail());
        $this->assertSame('New Name', $user->getDisplayName());
    }
}
