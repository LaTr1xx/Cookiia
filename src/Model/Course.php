<?php

namespace App\Model;

/**
 * Service d'un repas : entrée, plat ou dessert.
 */
enum Course: string
{
    case Starter = 'entree';
    case Main = 'plat';
    case Dessert = 'dessert';

    public function label(): string
    {
        return match ($this) {
            self::Starter => 'Entrée',
            self::Main => 'Plat',
            self::Dessert => 'Dessert',
        };
    }

    /** Ex. "une entrée" — pour "Ajouter une entrée". */
    public function withArticle(): string
    {
        return match ($this) {
            self::Starter => 'une entrée',
            self::Main => 'un plat',
            self::Dessert => 'un dessert',
        };
    }

    /** Ex. "Pas d'entrée". */
    public function emptyLabel(): string
    {
        return match ($this) {
            self::Starter => "Pas d'entrée",
            self::Main => 'Pas de plat',
            self::Dessert => 'Pas de dessert',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Starter => 'lucide:salad',
            self::Main => 'lucide:cooking-pot',
            self::Dessert => 'lucide:cake-slice',
        };
    }

    /** Classes Tailwind de la pastille du service. */
    public function badgeClass(): string
    {
        return match ($this) {
            self::Starter => 'bg-sage-100 text-forest-800',
            self::Main => 'bg-forest-700 text-white',
            self::Dessert => 'bg-amber-100 text-amber-800',
        };
    }
}
