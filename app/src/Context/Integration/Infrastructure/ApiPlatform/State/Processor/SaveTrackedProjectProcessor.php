<?php

declare(strict_types=1);

namespace App\Context\Integration\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Context\Integration\Application\Command\SaveTrackedProjectCommand;
use App\Context\Integration\Infrastructure\ApiPlatform\Dto\SaveTrackedProjectRequest;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\UuidV7;

class SaveTrackedProjectProcessor implements ProcessorInterface
{
    use HandleTrait;

    public function __construct(
        MessageBusInterface $commandBus,
    ) {
        $this->messageBus = $commandBus;
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        \assert($data instanceof SaveTrackedProjectRequest);

        return $this->handle(new SaveTrackedProjectCommand(
            integrationId: $uriVariables['integrationId'],
            providerProjectId: $data->providerProjectId,
            title: $data->title,
        ));
    }
}
