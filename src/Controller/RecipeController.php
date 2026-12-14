<?php

namespace App\Controller;

use App\Bus\QueryBusInterface;
use App\Query\GetRecipeSuggestionsQuery;
use App\ReadModel\RecipeSuggestions;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RecipeController extends AbstractController
{
    public function __construct(private readonly QueryBusInterface $queryBus)
    {
    }

    #[Route('/recettes', name: 'recipes', methods: ['GET'])]
    public function index(): Response
    {
        /** @var RecipeSuggestions $suggestions */
        $suggestions = $this->queryBus->ask(new GetRecipeSuggestionsQuery());

        return $this->render('recipes/index.html.twig', [
            'recipes' => $suggestions->random,
            'generated' => $suggestions->generated,
        ]);
    }
}
