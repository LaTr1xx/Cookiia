<?php

namespace App\Handler;

use App\Model\Course;
use App\Query\GetWeekPlanningQuery;
use App\ReadModel\WeekPlanning;
use App\Repository\MealPlanRepositoryInterface;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetWeekPlanningHandler
{
    public function __construct(
        private MealPlanRepositoryInterface $mealPlans,
        private ClockInterface $clock,
    ) {
    }

    public function __invoke(GetWeekPlanningQuery $query): WeekPlanning
    {
        $monday = $this->clock->now()->modify('monday this week')->setTime(0, 0);
        $week = $this->mealPlans->findWeek($monday);

        return new WeekPlanning($week, $this->mealPlans->suggestMeals($week), Course::cases());
    }
}
