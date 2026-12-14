<?php

namespace App\ReadModel;

use App\Model\Recipe;

/**
 * Résultat de GetRecipeSuggestionsQuery : la page Recettes.
 */
final readonly class RecipeSuggestions
{
    /**
     * @param list<Recipe> $random    recettes aléatoires
     * @param list<Recipe> $generated résultat simulé de la génération IA
     */
    public function __construct(
        public array $random,
        public array $generated,
    ) {
    }
}
