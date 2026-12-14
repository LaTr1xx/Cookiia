<?php

namespace App\Controller;

use App\Bus\QueryBusInterface;
use App\Query\GetProfileQuery;
use App\ReadModel\ProfileOverview;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfileController extends AbstractController
{
    public function __construct(private readonly QueryBusInterface $queryBus)
    {
    }

    #[Route('/profil', name: 'profile', methods: ['GET'])]
    public function index(): Response
    {
        /** @var ProfileOverview $profile */
        $profile = $this->queryBus->ask(new GetProfileQuery());

        return $this->render('profile/index.html.twig', [
            'profile' => $profile,
            'family' => $profile->family,
            'diets' => $profile->diets,
        ]);
    }
}
