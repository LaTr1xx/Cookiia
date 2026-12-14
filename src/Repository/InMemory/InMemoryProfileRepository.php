<?php

namespace App\Repository\InMemory;

use App\Model\Diet;
use App\Model\Person;
use App\Repository\ProfileRepositoryInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

/**
 * Profil en mémoire avec des données de démonstration (POC, pas de base de données).
 */
#[AsAlias(ProfileRepositoryInterface::class)]
final class InMemoryProfileRepository implements ProfileRepositoryInterface
{
    /** @var list<Diet> */
    private array $diets = [];

    private string $allergies = '';

    public function findFamilyMembers(): array
    {
        return [
            new Person('William', color: 'bg-amber-600', role: 'Adulte'),
            new Person('Delphine', color: 'bg-rose-500', role: 'Adulte'),
            new Person('Léo', color: 'bg-sky-600', role: 'Enfant'),
        ];
    }

    public function findDefaultDiets(): array
    {
        return $this->diets;
    }

    public function findDefaultAllergies(): string
    {
        return $this->allergies;
    }

    public function saveDietaryDefaults(array $diets, string $allergies): void
    {
        $this->diets = $diets;
        $this->allergies = $allergies;
    }
}
