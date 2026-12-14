<?php

namespace App\Command;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Ajoute la recette aux favoris, ou l'en retire si elle y est déjà (cœur).
 */
final readonly class ToggleFavoriteCommand
{
    public function __construct(
        #[Assert\NotBlank]
        public string $recipeId,
    ) {
    }
}
