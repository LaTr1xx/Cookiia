<?php

namespace App\ReadModel;

use App\Model\Course;
use App\Model\PlannedMeal;
use App\Model\PlanningDay;

/**
 * Résultat de GetWeekPlanningQuery : la page Planning.
 */
final readonly class WeekPlanning
{
    /**
     * @param list<PlanningDay>          $week
     * @param array<string, PlannedMeal> $suggestions repas suggérés pour les créneaux vides ("{jour}-{lunch|dinner}")
     * @param list<Course>               $courses
     */
    public function __construct(
        public array $week,
        public array $suggestions,
        public array $courses,
    ) {
    }

    /**
     * Tous les repas (planifiés puis suggérés), un panneau de détail par repas.
     *
     * @return list<PlannedMeal>
     */
    public function meals(): array
    {
        $meals = [];
        foreach ($this->week as $day) {
            foreach ([$day->lunch, $day->dinner] as $meal) {
                if (null !== $meal) {
                    $meals[] = $meal;
                }
            }
        }

        return [...$meals, ...array_values($this->suggestions)];
    }
}
