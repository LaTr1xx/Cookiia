<?php

namespace App\Exception;

/**
 * Demande d'intégration introuvable.
 */
final class JoinRequestNotFoundException extends \DomainException
{
    public function __construct(string $message = 'Aucune demande d\'intégration de cette personne.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
