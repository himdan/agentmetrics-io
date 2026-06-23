<?php

namespace App\Context\Identity\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Identity\Application\Command\AddOrganizationMemberCommand;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\UuidV7;

class AddOrganizationMemberProcessor implements ProcessorInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $commandBus,
    ) {
        $this->messageBus = $commandBus;
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        $organizationId = UuidV7::fromString($uriVariables['organizationId']);
        $userId = is_array($data) ? UuidV7::fromString($data['userId']) : UuidV7::fromString($data->userId);
        $role = is_array($data) ? $data['role'] : $data->role;

        return $this->handle(new AddOrganizationMemberCommand($organizationId, $userId, $role));
    }
}
