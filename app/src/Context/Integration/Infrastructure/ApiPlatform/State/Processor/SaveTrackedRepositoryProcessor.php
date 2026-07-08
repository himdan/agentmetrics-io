<?php

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Integration\Application\Command\SaveTrackedRepositoryCommand;
use App\Context\Integration\Infrastructure\ApiPlatform\Dto\SaveTrackedRepositoryRequest;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\UuidV7;

class SaveTrackedRepositoryProcessor implements ProcessorInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $commandBus,
    ) {
        $this->messageBus = $commandBus;
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        \assert($data instanceof SaveTrackedRepositoryRequest);

        return $this->handle(new SaveTrackedRepositoryCommand(
            integrationId: new UuidV7($uriVariables['integrationId']),
            providerRepoId: $data->providerRepoId,
            fullName: $data->fullName,
            name: $data->name,
            isPrivate: $data->isPrivate,
            htmlUrl: $data->htmlUrl,
            description: $data->description,
            defaultBranch: $data->defaultBranch,
        ));
    }
}
