<?php

namespace App\ReadModel;

use App\Model\Recipe;
use App\Model\RecipeCategory;

/**
 * Résultat de GetFavoriteRecipesQuery : la page Favoris.
 */
final readonly class FavoriteRecipes
{
    /**
     * @param list<Recipe>         $recipes
     * @param list<RecipeCategory> $categories
     */
    public function __construct(
        public array $recipes,
        public array $categories,
    ) {
    }
}
