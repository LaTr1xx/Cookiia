<?php

namespace App\Model;

final readonly class Recipe
{
    /**
     * @param string                                   $category slug : entrees, plats, desserts, petit-dejeuner, snacks
     * @param list<array{label: string, tone: string}> $tags     tone : green, orange, blue, teal
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $image,
        public int $durationMinutes,
        public int $servings,
        public string $difficulty,
        public string $category,
        public array $tags = [],
    ) {
    }
}
