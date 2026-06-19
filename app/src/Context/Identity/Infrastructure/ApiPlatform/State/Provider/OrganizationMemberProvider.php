<?php

namespace App\Context\Identity\Infrastructure\ApiPlatform\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Context\Identity\Application\Query\ListOrganizationMembersQuery;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\UuidV7;

class OrganizationMemberProvider implements ProviderInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $queryBus,
    ) {
        $this->messageBus = $queryBus;
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        try {
            $id = UuidV7::fromString($uriVariables['organizationId']);
        } catch (\InvalidArgumentException) {
            return [];
        }

        return $this->handle(new ListOrganizationMembersQuery($id));
    }
}
