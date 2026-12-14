<?php

namespace App\Bus;

/**
 * Bus des Queries (lectures) : une Query ne modifie rien et renvoie un résultat.
 */
interface QueryBusInterface
{
    public function ask(object $query): mixed;
}
