<?php

namespace App\Context\Identity\Infrastructure\ApiPlatform\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Context\Identity\Application\Query\GetOrganizationQuery;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\UuidV7;

class OrganizationItemProvider implements ProviderInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $queryBus,
    ) {
        $this->messageBus = $queryBus;
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        try {
            $id = UuidV7::fromString($uriVariables['id']);
        } catch (\InvalidArgumentException) {
            return null;
        }

        return $this->handle(new GetOrganizationQuery($id));
    }
}
