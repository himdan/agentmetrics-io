<?php

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Context\Integration\Application\Query\GetGithubOrganizationReposQuery;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\UuidV7;

class GetGithubOrganizationReposProvider implements ProviderInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $queryBus,
        private readonly RequestStack $requestStack,
    ) {
        $this->messageBus = $queryBus;
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $integrationId = new UuidV7($uriVariables['id'] ?? '');
        $request = $this->requestStack->getCurrentRequest();
        $organizationName = $request->query->get('organizationName', '');

        if ('' === $organizationName) {
            throw new \RuntimeException('Query parameter "organizationName" is required.');
        }

        return $this->handle(new GetGithubOrganizationReposQuery($integrationId, $organizationName));
    }
}
