<?php

namespace App\Exception;

/**
 * Une demande d'intégration est déjà en attente pour ce groupe privé.
 */
final class JoinRequestAlreadySentException extends \DomainException
{
    public function __construct(string $message = 'Vous avez déjà envoyé une demande pour ce groupe.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
