<?php

namespace App\Repository\InMemory;

use App\Model\Recipe;
use App\Repository\RecipeRepositoryInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

/**
 * Recettes en mémoire avec des données de démonstration (POC, pas de base de données).
 * L'état (favoris) ne vit que le temps d'une requête.
 */
#[AsAlias(RecipeRepositoryInterface::class)]
final class InMemoryRecipeRepository implements RecipeRepositoryInterface
{
    private const RANDOM = ['carbonara', 'curry-legumes', 'saumon-miel', 'salade-quinoa', 'ratatouille', 'soupe-legumes'];
    private const GENERATED = ['ai-bowl-quinoa', 'ai-curry-express', 'ai-poivrons-boulgour'];

    /** @var array<string, Recipe> */
    private array $recipes;

    /** @var array<string, true> ids des recettes favorites */
    private array $favoriteIds;

    public function __construct()
    {
        $this->recipes = [];
        foreach ($this->demoRecipes() as $recipe) {
            $this->recipes[$recipe->id] = $recipe;
        }
        $this->favoriteIds = array_fill_keys(
            ['pates-champignons', 'salade-bowl', 'curry-coco', 'lasagnes', 'poivrons-farcis', 'quinoa-legumes'],
            true,
        );
    }

    public function find(string $id): ?Recipe
    {
        return $this->recipes[$id] ?? null;
    }

    public function findRandom(): array
    {
        return $this->findByIds(self::RANDOM);
    }

    public function findGenerated(): array
    {
        return $this->findByIds(self::GENERATED);
    }

    public function findFavorites(): array
    {
        return $this->findByIds(array_keys($this->favoriteIds));
    }

    public function isFavorite(string $id): bool
    {
        return isset($this->favoriteIds[$id]);
    }

    public function addFavorite(string $id): void
    {
        $this->favoriteIds[$id] = true;
    }

    public function removeFavorite(string $id): void
    {
        unset($this->favoriteIds[$id]);
    }

    /**
     * @param list<string> $ids
     *
     * @return list<Recipe>
     */
    private function findByIds(array $ids): array
    {
        return array_values(array_filter(array_map(fn (string $id) => $this->recipes[$id] ?? null, $ids)));
    }

    /**
     * @return list<Recipe>
     */
    private function demoRecipes(): array
    {
        $ai = ['label' => 'Généré par IA', 'tone' => 'teal'];

        return [
            // ---------- Recettes "aléatoires" ----------
            new Recipe('carbonara', 'Pâtes carbonara', 'images/recipes/carbonara.jpg', 25, 2, 'Facile', 'plats',
                [['label' => 'Rapide', 'tone' => 'teal'], ['label' => 'Gourmand', 'tone' => 'orange']]),
            new Recipe('curry-legumes', 'Curry de légumes', 'images/recipes/curry-legumes.jpg', 30, 4, 'Facile', 'plats',
                [['label' => 'Végétarien', 'tone' => 'green'], ['label' => 'Équilibré', 'tone' => 'green']]),
            new Recipe('saumon-miel', 'Saumon au miel', 'images/recipes/saumon-miel.jpg', 20, 2, 'Facile', 'plats',
                [['label' => 'Poisson', 'tone' => 'blue'], ['label' => 'Léger', 'tone' => 'green']]),
            new Recipe('salade-quinoa', 'Salade quinoa', 'images/recipes/salade-quinoa.jpg', 15, 2, 'Facile', 'entrees',
                [['label' => 'Végétalien', 'tone' => 'green'], ['label' => 'Fraîcheur', 'tone' => 'blue']]),
            new Recipe('ratatouille', 'Ratatouille maison', 'images/recipes/ratatouille.jpg', 40, 4, 'Moyen', 'plats',
                [['label' => 'Végétarien', 'tone' => 'green'], ['label' => 'Healthy', 'tone' => 'orange']]),
            new Recipe('soupe-legumes', 'Soupe de légumes', 'images/recipes/soupe-legumes.jpg', 30, 4, 'Facile', 'entrees',
                [['label' => 'Légère', 'tone' => 'green'], ['label' => 'Réconfortante', 'tone' => 'orange']]),

            // ---------- Résultat simulé de la génération IA ----------
            new Recipe('ai-bowl-quinoa', 'Bowl de quinoa aux légumes rôtis', 'images/recipes/quinoa-legumes.jpg', 25, 2, 'Facile', 'plats',
                [$ai, ['label' => 'Végétarien', 'tone' => 'green']]),
            new Recipe('ai-curry-express', 'Curry coco express', 'images/recipes/curry-coco.jpg', 20, 2, 'Facile', 'plats',
                [$ai, ['label' => 'Réconfortant', 'tone' => 'orange']]),
            new Recipe('ai-poivrons-boulgour', 'Poivrons farcis au boulgour', 'images/recipes/poivrons-farcis.jpg', 30, 2, 'Moyen', 'plats',
                [$ai, ['label' => 'Équilibré', 'tone' => 'green']]),

            // ---------- Favoris ----------
            new Recipe('pates-champignons', 'Pâtes crémeuses aux champignons', 'images/recipes/pates-champignons.jpg', 25, 2, 'Facile', 'plats'),
            new Recipe('salade-bowl', 'Salade bowl estivale', 'images/recipes/salade-bowl.jpg', 15, 2, 'Facile', 'entrees'),
            new Recipe('curry-coco', 'Curry de légumes au lait de coco', 'images/recipes/curry-coco.jpg', 30, 4, 'Moyen', 'plats'),
            new Recipe('lasagnes', 'Lasagnes végétariennes', 'images/recipes/lasagnes.jpg', 45, 4, 'Moyen', 'plats'),
            new Recipe('poivrons-farcis', 'Poivrons farcis', 'images/recipes/poivrons-farcis.jpg', 40, 4, 'Moyen', 'plats'),
            new Recipe('quinoa-legumes', 'Quinoa aux légumes', 'images/recipes/quinoa-legumes.jpg', 40, 2, 'Facile', 'entrees'),
        ];
    }
}
