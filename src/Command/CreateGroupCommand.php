<?php

namespace App\Command;

use App\Model\Group;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Crée un groupe administré par l'utilisateur connecté.
 * Un code d'invitation unique de 6 lettres majuscules est généré.
 */
final readonly class CreateGroupCommand
{
    public function __construct(
        /** Identifiant choisi par l'appelant (slug), pour retrouver le groupe ensuite. */
        #[Assert\NotBlank]
        #[Assert\Regex('/^[a-z0-9-]+$/', message: 'Identifiant de groupe invalide.')]
        public string $groupId,

        #[Assert\NotBlank(message: 'Le nom du groupe est obligatoire.')]
        #[Assert\Length(min: 3, max: 40, minMessage: 'Le nom doit contenir au moins {{ limit }} caractères.', maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.')]
        public string $name,

        #[Assert\Choice(choices: [Group::VISIBILITY_PUBLIC, Group::VISIBILITY_PRIVATE], message: 'Visibilité inconnue.')]
        public string $visibility = Group::VISIBILITY_PRIVATE,
    ) {
    }
}
