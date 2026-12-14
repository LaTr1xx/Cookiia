<?php

namespace App\Controller;

use App\Bus\QueryBusInterface;
use App\Query\GetFavoriteRecipesQuery;
use App\ReadModel\FavoriteRecipes;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FavoriteController extends AbstractController
{
    public function __construct(private readonly QueryBusInterface $queryBus)
    {
    }

    #[Route('/favoris', name: 'favorites', methods: ['GET'])]
    public function index(): Response
    {
        /** @var FavoriteRecipes $favorites */
        $favorites = $this->queryBus->ask(new GetFavoriteRecipesQuery());

        return $this->render('favorites/index.html.twig', [
            'recipes' => $favorites->recipes,
            'categories' => $favorites->categories,
        ]);
    }
}
