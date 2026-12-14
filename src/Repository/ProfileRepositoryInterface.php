<?php

namespace App\Repository;

use App\Model\Diet;
use App\Model\Person;

/**
 * Profil de l'utilisateur connecté : famille et réglages alimentaires par défaut.
 */
interface ProfileRepositoryInterface
{
    /**
     * @return list<Person>
     */
    public function findFamilyMembers(): array;

    /**
     * @return list<Diet>
     */
    public function findDefaultDiets(): array;

    public function findDefaultAllergies(): string;

    /**
     * @param list<Diet> $diets
     */
    public function saveDietaryDefaults(array $diets, string $allergies): void;
}
