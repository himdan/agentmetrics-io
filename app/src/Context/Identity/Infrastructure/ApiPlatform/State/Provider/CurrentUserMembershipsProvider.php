<?php

namespace App\Context\Identity\Infrastructure\ApiPlatform\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Context\Identity\Application\Query\ListCurrentUserMembershipsQuery;
use App\Shared\Infrastructure\Security\KeycloakUser;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class CurrentUserMembershipsProvider implements ProviderInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $queryBus,
        private readonly TokenStorageInterface $tokenStorage,
    ) {
        $this->messageBus = $queryBus;
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        $token = $this->tokenStorage->getToken();
        $user = $token?->getUser();

        if (!$user instanceof KeycloakUser) {
            return [];
        }

        return $this->handle(new ListCurrentUserMembershipsQuery($user->getUserIdentifier()));
    }
}
