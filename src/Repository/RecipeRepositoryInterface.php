<?php

namespace App\Repository;

use App\Model\Recipe;

interface RecipeRepositoryInterface
{
    public function find(string $id): ?Recipe;

    /**
     * Sélection de recettes "aléatoires" de la page Recettes.
     *
     * @return list<Recipe>
     */
    public function findRandom(): array;

    /**
     * Recettes proposées par la génération IA (POC : résultat fixe).
     *
     * @return list<Recipe>
     */
    public function findGenerated(): array;

    /**
     * @return list<Recipe>
     */
    public function findFavorites(): array;

    public function isFavorite(string $id): bool;

    public function addFavorite(string $id): void;

    public function removeFavorite(string $id): void;
}
