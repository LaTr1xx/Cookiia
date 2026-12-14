<?php

namespace App\Handler;

use App\Model\RecipeCategory;
use App\Query\GetFavoriteRecipesQuery;
use App\ReadModel\FavoriteRecipes;
use App\Repository\RecipeRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetFavoriteRecipesHandler
{
    public function __construct(private RecipeRepositoryInterface $recipes)
    {
    }

    public function __invoke(GetFavoriteRecipesQuery $query): FavoriteRecipes
    {
        return new FavoriteRecipes($this->recipes->findFavorites(), RecipeCategory::cases());
    }
}
