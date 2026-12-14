<?php

namespace App\Exception;

/**
 * Action réservée aux administrateurs du groupe.
 */
final class NotGroupAdminException extends \DomainException
{
    public function __construct(string $message = 'Seul un administrateur peut faire cette action.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
