<?php

namespace App\ReadModel;

use App\Model\Diet;
use App\Model\Person;

/**
 * Résultat de GetProfileQuery : la page Profil.
 */
final readonly class ProfileOverview
{
    /**
     * @param list<Person> $family
     * @param list<Diet>   $diets        tous les régimes proposés
     * @param list<Diet>   $defaultDiets régimes cochés par défaut
     */
    public function __construct(
        public array $family,
        public array $diets,
        public array $defaultDiets,
        public string $defaultAllergies,
    ) {
    }

    public function hasDefaultDiet(Diet $diet): bool
    {
        return \in_array($diet, $this->defaultDiets, true);
    }
}
