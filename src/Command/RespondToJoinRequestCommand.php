<?php

namespace App\Command;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Un administrateur accepte ou refuse une demande d'intégration à son groupe privé.
 */
final readonly class RespondToJoinRequestCommand
{
    public function __construct(
        #[Assert\NotBlank]
        public string $groupId,

        #[Assert\NotBlank]
        public string $personName,

        public bool $accept,
    ) {
    }
}
