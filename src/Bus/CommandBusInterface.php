<?php

namespace App\Bus;

/**
 * Bus des Commands (écritures) : une Command modifie l'état et ne renvoie rien.
 */
interface CommandBusInterface
{
    public function dispatch(object $command): void;
}
