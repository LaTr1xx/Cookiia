<?php

namespace App\Model;

/**
 * Catégorie d'une recette (filtres de la page Favoris).
 */
enum RecipeCategory: string
{
    case Starters = 'entrees';
    case Mains = 'plats';
    case Desserts = 'desserts';
    case Breakfast = 'petit-dejeuner';
    case Snacks = 'snacks';

    public function label(): string
    {
        return match ($this) {
            self::Starters => 'Entrées',
            self::Mains => 'Plats',
            self::Desserts => 'Desserts',
            self::Breakfast => 'Petit-déjeuner',
            self::Snacks => 'Snacks',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Starters => 'lucide:salad',
            self::Mains => 'lucide:cooking-pot',
            self::Desserts => 'lucide:cake-slice',
            self::Breakfast => 'lucide:croissant',
            self::Snacks => 'lucide:popcorn',
        };
    }
}
