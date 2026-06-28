<?php

namespace App\Context\Integration\Infrastructure\Repository;

use App\Context\Integration\Domain\Integration;
use App\Context\Integration\Domain\IntegrationRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\UuidV7;

class DoctrineIntegrationRepository implements IntegrationRepositoryInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function save(Integration $integration): void
    {
        $this->entityManager->persist($integration);
        $this->entityManager->flush();
    }

    public function findById(UuidV7 $id): ?Integration
    {
        return $this->entityManager->find(Integration::class, $id);
    }

    public function findByOrganizationAndType(UuidV7 $organizationId, string $providerType): ?Integration
    {
        return $this->entityManager
            ->getRepository(Integration::class)
            ->findOneBy([
                'organizationId.value' => $organizationId,
                'providerType' => $providerType,
            ]);
    }

    public function findActiveByType(string $providerType): array
    {
        return $this->entityManager
            ->getRepository(Integration::class)
            ->findBy(['providerType' => $providerType]);
    }

    public function findByOrganization(UuidV7 $organizationId): array
    {
        return $this->entityManager
            ->getRepository(Integration::class)
            ->findBy(['organizationId.value' => $organizationId]);
    }

    public function remove(Integration $integration): void
    {
        $this->entityManager->remove($integration);
        $this->entityManager->flush();
    }
}
