<?php

namespace App\Exception;

/**
 * Groupe privé consulté par une personne qui n'en est pas membre.
 */
final class GroupAccessDeniedException extends \DomainException
{
    public function __construct(string $message = 'Ce groupe est privé.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
