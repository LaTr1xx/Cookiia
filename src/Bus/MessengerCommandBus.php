<?php

namespace App\Bus;

use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsAlias(CommandBusInterface::class)]
final readonly class MessengerCommandBus implements CommandBusInterface
{
    public function __construct(
        #[Target('command.bus')]
        private MessageBusInterface $commandBus,
    ) {
    }

    public function dispatch(object $command): void
    {
        try {
            $this->commandBus->dispatch($command);
        } catch (HandlerFailedException $e) {
            // Relance l'exception métier d'origine plutôt que l'enveloppe Messenger
            throw current($e->getWrappedExceptions()) ?: $e;
        }
    }
}
