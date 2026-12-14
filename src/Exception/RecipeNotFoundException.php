<?php

namespace App\Exception;

/**
 * Recette introuvable.
 */
final class RecipeNotFoundException extends \DomainException
{
    public function __construct(string $message = 'Recette introuvable.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
