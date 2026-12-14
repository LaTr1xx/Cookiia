<?php

namespace App\Exception;

/**
 * L'utilisateur est déjà membre du groupe qu'il tente de rejoindre.
 */
final class AlreadyGroupMemberException extends \DomainException
{
    public function __construct(string $message = 'Vous faites déjà partie de ce groupe.', ?\Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
    }
}
