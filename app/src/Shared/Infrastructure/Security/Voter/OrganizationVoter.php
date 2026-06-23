<?php

namespace App\Shared\Infrastructure\Security\Voter;

use App\Context\Identity\Domain\Organization;
use App\Context\Identity\Domain\OrganizationMemberRepositoryInterface;
use App\Context\Identity\Domain\UserRepositoryInterface;
use App\Shared\Infrastructure\Security\KeycloakUser;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class OrganizationVoter extends Voter
{
    public const MEMBER = 'ORGANIZATION_MEMBER';
    public const ADMIN = 'ORGANIZATION_ADMIN';
    public const OWNER = 'ORGANIZATION_OWNER';

    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly OrganizationMemberRepositoryInterface $memberRepository,
    ) {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::MEMBER, self::ADMIN, self::OWNER], true)
            && $subject instanceof Organization;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof KeycloakUser) {
            return false;
        }

        $appUser = $this->userRepository->findByKeycloakId($user->getUserIdentifier());
        if (null === $appUser) {
            return false;
        }

        $member = $this->memberRepository->findByOrganizationAndUser($subject, $appUser);
        if (null === $member) {
            return false;
        }

        return match ($attribute) {
            self::MEMBER => true,
            self::ADMIN => in_array($member->getRole()->value, ['admin', 'owner'], true),
            self::OWNER => 'owner' === $member->getRole()->value,
            default => false,
        };
    }
}
