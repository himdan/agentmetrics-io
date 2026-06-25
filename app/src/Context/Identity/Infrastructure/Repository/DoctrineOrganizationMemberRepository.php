<?php

namespace App\Context\Identity\Infrastructure\Repository;

use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationMember;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\UuidV7;

class DoctrineOrganizationMemberRepository implements OrganizationMemberRepositoryInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function save(OrganizationMember $member): void
    {
        $this->entityManager->persist($member);
        $this->entityManager->flush();
    }

    public function findById(UuidV7 $id): ?OrganizationMember
    {
        return $this->entityManager->find(OrganizationMember::class, $id);
    }

    public function findByOrganization(Organization $organization): array
    {
        return $this->entityManager
            ->getRepository(OrganizationMember::class)
            ->findBy(['organization' => $organization]);
    }

    public function findByUser(User $user): array
    {
        return $this->entityManager
            ->getRepository(OrganizationMember::class)
            ->findBy(['user' => $user]);
    }

    public function findByOrganizationAndUser(Organization $organization, User $user): ?OrganizationMember
    {
        return $this->entityManager
            ->getRepository(OrganizationMember::class)
            ->findOneBy([
                'organization' => $organization,
                'user' => $user,
            ]);
    }

    public function remove(OrganizationMember $member): void
    {
        $this->entityManager->remove($member);
        $this->entityManager->flush();
    }

    public function countByOrganization(Organization $organization): int
    {
        return $this->entityManager
            ->createQueryBuilder()
            ->select('COUNT(m.id)')
            ->from(OrganizationMember::class, 'm')
            ->where('m.organization = :org')
            ->setParameter('org', $organization)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countOwnersByOrganization(Organization $organization): int
    {
        return $this->entityManager
            ->createQueryBuilder()
            ->select('COUNT(m.id)')
            ->from(OrganizationMember::class, 'm')
            ->where('m.organization = :org')
            ->andWhere('m.role = :role')
            ->setParameter('org', $organization)
            ->setParameter('role', 'owner')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
