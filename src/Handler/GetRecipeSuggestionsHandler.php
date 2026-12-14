<?php

namespace App\Handler;

use App\Query\GetRecipeSuggestionsQuery;
use App\ReadModel\RecipeSuggestions;
use App\Repository\RecipeRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetRecipeSuggestionsHandler
{
    public function __construct(private RecipeRepositoryInterface $recipes)
    {
    }

    public function __invoke(GetRecipeSuggestionsQuery $query): RecipeSuggestions
    {
        return new RecipeSuggestions($this->recipes->findRandom(), $this->recipes->findGenerated());
    }
}
