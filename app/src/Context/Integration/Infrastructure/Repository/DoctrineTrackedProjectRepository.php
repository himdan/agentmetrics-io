<?php

declare(strict_types=1);

namespace App\Context\Integration\Infrastructure\Repository;

use App\Context\Integration\Domain\TrackedProject;
use App\Context\Integration\Domain\TrackedProjectRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\UuidV7;

class DoctrineTrackedProjectRepository implements TrackedProjectRepositoryInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function save(TrackedProject $trackedProject): void
    {
        $this->entityManager->persist($trackedProject);
        $this->entityManager->flush();
    }

    public function findById(UuidV7 $id): ?TrackedProject
    {
        return $this->entityManager->find(TrackedProject::class, $id);
    }

    public function findByIntegration(UuidV7 $integrationId): array
    {
        return $this->entityManager
            ->getRepository(TrackedProject::class)
            ->findBy(['integration' => $integrationId]);
    }

    public function findByIntegrationAndProviderProjectId(UuidV7 $integrationId, string $providerProjectId): ?TrackedProject
    {
        return $this->entityManager
            ->getRepository(TrackedProject::class)
            ->findOneBy([
                'integration' => $integrationId,
                'providerProjectId' => $providerProjectId,
            ]);
    }

    public function remove(TrackedProject $trackedProject): void
    {
        $this->entityManager->remove($trackedProject);
        $this->entityManager->flush();
    }
}
