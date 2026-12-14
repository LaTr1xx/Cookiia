<?php

namespace App\Exception;

/**
 * Groupe introuvable (id ou code inconnu).
 */
final class GroupNotFoundException extends \DomainException
{
    public function __construct(string $message = 'Aucun groupe ne correspond.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
