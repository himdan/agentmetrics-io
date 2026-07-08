<?php

namespace App\Context\Integration\Infrastructure\Repository;

use App\Context\Integration\Domain\OAuthState;
use App\Context\Integration\Domain\OAuthStateRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;

class DoctrineOAuthStateRepository implements OAuthStateRepositoryInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function save(OAuthState $state): void
    {
        $this->entityManager->persist($state);
        $this->entityManager->flush();
    }

    public function findByState(string $state): ?OAuthState
    {
        return $this->entityManager
            ->getRepository(OAuthState::class)
            ->findOneBy(['state' => $state]);
    }

    public function remove(OAuthState $state): void
    {
        $this->entityManager->remove($state);
        $this->entityManager->flush();
    }

    public function findById(string $id): ?OAuthState
    {
        return $this->entityManager
            ->getRepository(OAuthState::class)
            ->find($id);
    }
}
