<?php

declare(strict_types=1);

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Context\Integration\Application\Query\GetGithubProjectItemsQuery;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\UuidV7;

class GetGithubProjectItemsProvider implements ProviderInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $queryBus,
    ) {
        $this->messageBus = $queryBus;
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        return $this->handle(new GetGithubProjectItemsQuery(
            integrationId: $uriVariables['id'],
            projectNodeId: $context['filters']['projectNodeId'] ?? '',
            repoName: $context['filters']['repoName'] ?? null,
        ));
    }
}
