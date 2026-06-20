<?php

namespace App\Context\Identity\Infrastructure\Repository;

use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\UuidV7;

class DoctrineOrganizationRepository implements OrganizationRepositoryInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function save(Organization $organization): void
    {
        $this->entityManager->persist($organization);
        $this->entityManager->flush();
    }

    public function findById(UuidV7 $id): ?Organization
    {
        return $this->entityManager->find(Organization::class, $id);
    }

    public function findAll(): array
    {
        return $this->entityManager
            ->getRepository(Organization::class)
            ->findAll();
    }

    public function delete(Organization $organization): void
    {
        $this->entityManager->remove($organization);
        $this->entityManager->flush();
    }

    public function count(): int
    {
        return $this->entityManager
            ->createQueryBuilder()
            ->select('COUNT(o.id)')
            ->from(Organization::class, 'o')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
