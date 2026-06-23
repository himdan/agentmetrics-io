<?php

namespace App\Context\Identity\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Identity\Application\Command\RemoveOrganizationMemberCommand;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\UuidV7;

class RemoveOrganizationMemberProcessor implements ProcessorInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $commandBus,
    ) {
        $this->messageBus = $commandBus;
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        $organizationId = UuidV7::fromString($uriVariables['organizationId']);
        $userId = UuidV7::fromString($uriVariables['userId']);

        $this->handle(new RemoveOrganizationMemberCommand($organizationId, $userId));

        return null;
    }
}
