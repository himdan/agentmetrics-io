<?php

namespace App\Context\Integration\Infrastructure\Repository;

use App\Context\Integration\Domain\TrackedRepository;
use App\Context\Integration\Domain\TrackedRepositoryRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\UuidV7;

class DoctrineTrackedRepositoryRepository implements TrackedRepositoryRepositoryInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function save(TrackedRepository $trackedRepository): void
    {
        $this->entityManager->persist($trackedRepository);
        $this->entityManager->flush();
    }

    public function findById(UuidV7 $id): ?TrackedRepository
    {
        return $this->entityManager->find(TrackedRepository::class, $id);
    }

    public function findByIntegration(UuidV7 $integrationId): array
    {
        return $this->entityManager
            ->getRepository(TrackedRepository::class)
            ->findBy(['integration' => $integrationId]);
    }

    public function findByIntegrationAndProviderRepoId(UuidV7 $integrationId, string $providerRepoId): ?TrackedRepository
    {
        return $this->entityManager
            ->getRepository(TrackedRepository::class)
            ->findOneBy([
                'integration' => $integrationId,
                'providerRepoId' => $providerRepoId,
            ]);
    }

    public function remove(TrackedRepository $trackedRepository): void
    {
        $this->entityManager->remove($trackedRepository);
        $this->entityManager->flush();
    }
}
