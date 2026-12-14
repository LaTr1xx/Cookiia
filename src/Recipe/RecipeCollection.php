<?php

namespace App\Recipe;

final readonly class RecipeCollection
{
    public function __construct(
        public string $name,
        public int $recipeCount,
        public string $image,
    ) {
    }
}
