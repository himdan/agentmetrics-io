<?php

namespace App\Context\Identity\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Identity\Application\Command\CreateOrganizationCommand;
use App\Context\Identity\Domain\Organization;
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
     * @param Organization|array $data The deserialized request data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        $name = is_array($data) ? $data['name'] : $data->getName();

        return $this->handle(new CreateOrganizationCommand(
            name: $name,
            ownerKeycloakId: '00000000-0000-0000-0000-000000000000',
            ownerEmail: 'system@agentmetrics.io',
            ownerDisplayName: 'System',
        ));
    }
}
