<?php

namespace App\Model;

/**
 * Régimes alimentaires proposés (profil global et préférences par repas).
 */
enum Diet: string
{
    case Vegetarian = 'vegetarien';
    case Vegan = 'vegetalien';
    case Pescatarian = 'pescetarien';
    case GlutenFree = 'sans-gluten';
    case LactoseFree = 'sans-lactose';
    case PorkFree = 'sans-porc';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $diet) => $diet->value, self::cases());
    }

    public function label(): string
    {
        return match ($this) {
            self::Vegetarian => 'Végétarien',
            self::Vegan => 'Végétalien',
            self::Pescatarian => 'Pescétarien',
            self::GlutenFree => 'Sans gluten',
            self::LactoseFree => 'Sans lactose',
            self::PorkFree => 'Sans porc',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Vegetarian => 'lucide:carrot',
            self::Vegan => 'lucide:sprout',
            self::Pescatarian => 'lucide:fish',
            self::GlutenFree => 'lucide:wheat-off',
            self::LactoseFree => 'lucide:milk-off',
            self::PorkFree => 'lucide:ban',
        };
    }
}
