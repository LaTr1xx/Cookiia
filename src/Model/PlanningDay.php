<?php

namespace App\Model;

final readonly class PlanningDay
{
    private const DAY_NAMES = [1 => 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
    private const MONTH_ABBR = [1 => 'Janv.', 'Févr.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'];

    public function __construct(
        public \DateTimeImmutable $date,
        public ?PlannedMeal $lunch = null,
        public ?PlannedMeal $dinner = null,
    ) {
    }

    public function dayName(): string
    {
        return self::DAY_NAMES[(int) $this->date->format('N')];
    }

    public function shortDate(): string
    {
        return $this->date->format('j').' '.self::MONTH_ABBR[(int) $this->date->format('n')];
    }
}
