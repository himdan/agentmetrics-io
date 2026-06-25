<?php

namespace App\Context\Identity\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Identity\Application\Command\CreateOrganizationCommand;
use App\Context\Identity\Domain\Organization;
use App\Shared\Infrastructure\Security\KeycloakUser;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class CreateOrganizationProcessor implements ProcessorInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $commandBus,
        private readonly TokenStorageInterface $tokenStorage,
    ) {
        $this->messageBus = $commandBus;
    }

    /**
     * @param Organization|array $data The deserialized request data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        $name = is_array($data) ? $data['name'] : $data->getName();

        $token = $this->tokenStorage->getToken();
        $keycloakUser = $token?->getUser();

        if ($keycloakUser instanceof KeycloakUser) {
            $ownerKeycloakId = $keycloakUser->getUserIdentifier();
            $ownerEmail = $keycloakUser->getEmail();
            $ownerDisplayName = $keycloakUser->getEmail();
        } else {
            $ownerKeycloakId = '00000000-0000-0000-0000-000000000000';
            $ownerEmail = 'system@agentmetrics.io';
            $ownerDisplayName = 'System';
        }

        return $this->handle(new CreateOrganizationCommand(
            name: $name,
            ownerKeycloakId: $ownerKeycloakId,
            ownerEmail: $ownerEmail,
            ownerDisplayName: $ownerDisplayName,
        ));
    }
}
