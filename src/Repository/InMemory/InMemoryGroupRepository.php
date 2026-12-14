<?php

namespace App\Repository\InMemory;

use App\Model\Group;
use App\Model\Person;
use App\Repository\GroupRepositoryInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

/**
 * Groupes en mémoire avec des données de démonstration (POC, pas de base de données).
 * L'état ne vit que le temps d'une requête.
 */
#[AsAlias(GroupRepositoryInterface::class)]
final class InMemoryGroupRepository implements GroupRepositoryInterface
{
    /** @var array<string, Group> */
    private array $groups = [];

    public function __construct()
    {
        foreach ($this->demoGroups() as $group) {
            $this->groups[$group->id] = $group;
        }
    }

    public function findAll(): array
    {
        return array_values($this->groups);
    }

    public function find(string $id): ?Group
    {
        return $this->groups[$id] ?? null;
    }

    public function findByCode(string $code): ?Group
    {
        foreach ($this->groups as $group) {
            if ($group->code === $code) {
                return $group;
            }
        }

        return null;
    }

    public function codeExists(string $code): bool
    {
        return null !== $this->findByCode($code);
    }

    public function save(Group $group): void
    {
        $this->groups[$group->id] = $group;
    }

    /**
     * @return list<Group>
     */
    private function demoGroups(): array
    {
        $p = static fn (string $name, string $color) => new Person($name, $color);

        return [
            // Groupe privé administré par l'utilisateur : il valide les demandes
            new Group('famille-dupont', 'DUPONT', 'Famille Dupont', 'lucide:house', Group::VISIBILITY_PRIVATE, [
                $p('William', 'bg-amber-600'), $p('Delphine', 'bg-rose-500'), $p('Léo', 'bg-sky-600'),
                $p('Mamie Jo', 'bg-violet-500'), $p('Paul', 'bg-teal-600'),
            ], isAdmin: true, requests: [
                $p('Camille', 'bg-violet-500'), $p('Hugo', 'bg-cyan-600'),
            ]),
            new Group('amis-gourmands', 'GOURMA', 'Amis gourmands', 'lucide:utensils-crossed', Group::VISIBILITY_PUBLIC, [
                $p('Baptiste', 'bg-sky-600'), $p('Nicolas', 'bg-forest-600'), $p('Camille', 'bg-violet-500'),
                $p('Lucas', 'bg-teal-600'), $p('Sarah', 'bg-pink-500'), $p('Thomas', 'bg-indigo-500'),
                $p('Inès', 'bg-orange-500'), $p('Hugo', 'bg-cyan-600'),
            ]),
            // Groupe privé dont l'utilisateur est simple membre
            new Group('cuisine-partage', 'PARTAG', 'Cuisine & Partage', 'lucide:chef-hat', Group::VISIBILITY_PRIVATE, [
                $p('Emma', 'bg-lime-600'), $p('Jules', 'bg-red-500'), $p('Chloé', 'bg-fuchsia-500'),
                $p('Élodie', 'bg-emerald-600'), $p('Marc', 'bg-amber-600'), $p('Nadia', 'bg-rose-500'),
                $p('Yanis', 'bg-sky-600'), $p('Léa', 'bg-violet-500'), $p('Karim', 'bg-teal-600'),
                $p('Zoé', 'bg-pink-500'), $p('Victor', 'bg-indigo-500'), $p('Manon', 'bg-orange-500'),
            ]),

            // ---------- Groupes que l'utilisateur peut rejoindre (codes de démo) ----------
            new Group('brunch-dimanche', 'BRUNCH', 'Brunch du dimanche', 'lucide:coffee', Group::VISIBILITY_PUBLIC, [
                $p('Sarah', 'bg-pink-500'), $p('Thomas', 'bg-indigo-500'), $p('Zoé', 'bg-pink-500'),
                $p('Karim', 'bg-teal-600'),
            ], isMember: false),
            new Group('veggie-lovers', 'VEGGIE', 'Veggie Lovers', 'lucide:leaf', Group::VISIBILITY_PRIVATE, [
                $p('Emma', 'bg-lime-600'), $p('Léa', 'bg-violet-500'), $p('Yanis', 'bg-sky-600'),
                $p('Nadia', 'bg-rose-500'), $p('Victor', 'bg-indigo-500'), $p('Manon', 'bg-orange-500'),
            ], isMember: false),
        ];
    }
}
