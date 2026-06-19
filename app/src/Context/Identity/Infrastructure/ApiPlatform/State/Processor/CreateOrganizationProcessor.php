<?php

namespace App\Context\Identity\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Identity\Application\Command\CreateOrganizationCommand;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

class CreateOrganizationProcessor implements ProcessorInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $commandBus,
    ) {
        $this->messageBus = $commandBus;
    }

    /**
     * @param object $data The deserialized request data (array or DTO)
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        $name = is_array($data) ? $data['name'] : $data->name;

        return $this->handle(new CreateOrganizationCommand(
            name: $name,
            ownerKeycloakId: 'placeholder', // TODO: extract from JWT token
            ownerEmail: 'placeholder@example.com', // TODO: extract from JWT token
            ownerDisplayName: 'Placeholder', // TODO: extract from JWT token
        ));
    }
}
