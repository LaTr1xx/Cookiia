<?php

namespace App\Model;

/**
 * Un plat (recette) : entrée, plat principal ou dessert.
 */
final readonly class Meal
{
    /**
     * @param string|null  $image       chemin d'asset, null = pas de photo (une icône est affichée)
     * @param list<string> $ingredients
     * @param list<string> $steps
     */
    public function __construct(
        public string $id,
        public string $name,
        public ?string $image,
        public int $durationMinutes,
        public int $servings,
        public string $difficulty,
        public array $ingredients,
        public array $steps,
    ) {
    }
}
