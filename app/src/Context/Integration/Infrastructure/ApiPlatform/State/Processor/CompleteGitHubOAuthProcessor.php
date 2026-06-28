<?php

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Integration\Application\Command\CompleteGitHubOAuthCommand;
use App\Context\Integration\Infrastructure\ApiPlatform\Dto\AuthorizedCompleteRequest;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

class CompleteGitHubOAuthProcessor implements ProcessorInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $commandBus,
    ) {
        $this->messageBus = $commandBus;
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        \assert($data instanceof AuthorizedCompleteRequest);

        return $this->handle(new CompleteGitHubOAuthCommand($data->code, $data->state, $data->osid));
    }
}
