<?php

namespace App\Context\Identity\Infrastructure\Repository;

use App\Context\Identity\Domain\User;
use App\Context\Identity\Domain\UserRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\UuidV7;

class DoctrineUserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function save(User $user): void
    {
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }

    public function findById(UuidV7 $id): ?User
    {
        return $this->entityManager->find(User::class, $id);
    }

    public function findByKeycloakId(string $keycloakId): ?User
    {
        return $this->entityManager
            ->getRepository(User::class)
            ->findOneBy(['keycloakId' => $keycloakId]);
    }

    public function findAll(): array
    {
        return $this->entityManager
            ->getRepository(User::class)
            ->findAll();
    }
}
