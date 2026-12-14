<?php

namespace App\Controller;

use App\Bus\QueryBusInterface;
use App\Query\GetWeekPlanningQuery;
use App\ReadModel\WeekPlanning;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PlanningController extends AbstractController
{
    public function __construct(private readonly QueryBusInterface $queryBus)
    {
    }

    #[Route('/planning', name: 'planning', methods: ['GET'])]
    public function index(): Response
    {
        /** @var WeekPlanning $planning */
        $planning = $this->queryBus->ask(new GetWeekPlanningQuery());

        return $this->render('planning/index.html.twig', [
            'week' => $planning->week,
            // POC : suggestions pré-calculées, révélées par le bouton "Planifier" (planner_controller.js)
            'suggestions' => $planning->suggestions,
            'meals' => $planning->meals(),
            'courses' => $planning->courses,
        ]);
    }
}
