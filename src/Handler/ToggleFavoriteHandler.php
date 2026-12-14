<?php

namespace App\Handler;

use App\Command\ToggleFavoriteCommand;
use App\Exception\RecipeNotFoundException;
use App\Repository\RecipeRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class ToggleFavoriteHandler
{
    public function __construct(private RecipeRepositoryInterface $recipes)
    {
    }

    public function __invoke(ToggleFavoriteCommand $command): void
    {
        if (null === $this->recipes->find($command->recipeId)) {
            throw new RecipeNotFoundException();
        }

        $this->recipes->isFavorite($command->recipeId)
            ? $this->recipes->removeFavorite($command->recipeId)
            : $this->recipes->addFavorite($command->recipeId);
    }
}
