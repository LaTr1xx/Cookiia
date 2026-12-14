<?php

namespace App\Command;

use App\Model\Group;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * L'utilisateur connecté rejoint un groupe avec son code :
 *   groupe public → il devient membre immédiatement ;
 *   groupe privé  → une demande d'intégration est envoyée à l'administrateur.
 */
final readonly class JoinGroupCommand
{
    public function __construct(
        #[Assert\Regex('/^'.Group::CODE_PATTERN.'$/', message: 'Le code doit contenir exactement 6 lettres majuscules.')]
        public string $code,
    ) {
    }
}
