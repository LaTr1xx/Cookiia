<?php

namespace App\Bus;

use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsAlias(QueryBusInterface::class)]
final class MessengerQueryBus implements QueryBusInterface
{
    use HandleTrait;

    public function __construct(
        #[Target('query.bus')]
        MessageBusInterface $queryBus,
    ) {
        // Propriété attendue par HandleTrait
        $this->messageBus = $queryBus;
    }

    public function ask(object $query): mixed
    {
        try {
            return $this->handle($query);
        } catch (HandlerFailedException $e) {
            throw current($e->getWrappedExceptions()) ?: $e;
        }
    }
}
