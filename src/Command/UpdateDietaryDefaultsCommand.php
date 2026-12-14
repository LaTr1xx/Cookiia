<?php

namespace App\Command;

use App\Model\Diet;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Enregistre le régime et les allergies par défaut du profil (appliqués à tous les repas).
 */
final readonly class UpdateDietaryDefaultsCommand
{
    /**
     * @param list<string> $diets valeurs de App\Model\Diet (ex. "vegetarien")
     */
    public function __construct(
        #[Assert\Choice(callback: [Diet::class, 'values'], multiple: true, multipleMessage: 'Régime inconnu : {{ value }}.')]
        public array $diets = [],

        #[Assert\Length(max: 255, maxMessage: 'Les allergies ne peuvent pas dépasser {{ limit }} caractères.')]
        public string $allergies = '',
    ) {
    }
}
