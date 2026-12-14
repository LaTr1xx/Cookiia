<?php

namespace App\Repository;

use App\Model\PlannedMeal;
use App\Model\PlanningDay;

interface MealPlanRepositoryInterface
{
    /**
     * Semaine planifiée, du lundi au dimanche.
     *
     * @return list<PlanningDay>
     */
    public function findWeek(\DateTimeImmutable $monday): array;

    /**
     * Repas suggérés pour les créneaux vides de la semaine.
     * Clé : "{index du jour}-lunch" ou "{index du jour}-dinner".
     *
     * @param list<PlanningDay> $week
     *
     * @return array<string, PlannedMeal>
     */
    public function suggestMeals(array $week): array;
}
