<?php

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Integration\Application\Command\AuthorizeGitHubCommand;
use App\Context\Integration\Infrastructure\ApiPlatform\Dto\AuthorizeRequest;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\UuidV7;

class AuthorizeGitHubProcessor implements ProcessorInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $commandBus,
    ) {
        $this->messageBus = $commandBus;
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        \assert($data instanceof AuthorizeRequest);

        $organizationId = new UuidV7($data->organizationId);
        $integrationId = null !== $data->integrationId ? new UuidV7($data->integrationId) : null;

        $result = $this->handle(new AuthorizeGitHubCommand($organizationId, $integrationId));

        return new class($result['redirect_url'], $result['state']) {
            public function __construct(
                public readonly string $redirectUrl,
                public readonly string $state,
            ) {
            }
        };
    }
}
