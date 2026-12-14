<?php

namespace App\Model;

/**
 * Repas planifié (déjeuner ou dîner) : entrée, plat et dessert, chacun au choix.
 */
final readonly class PlannedMeal
{
    public function __construct(
        public string $id,
        public ?Meal $starter = null,
        public ?Meal $main = null,
        public ?Meal $dessert = null,
    ) {
        if (null === $starter && null === $main && null === $dessert) {
            throw new \InvalidArgumentException('Un repas doit contenir au moins une entrée, un plat ou un dessert.');
        }
    }

    public function dish(Course $course): ?Meal
    {
        return match ($course) {
            Course::Starter => $this->starter,
            Course::Main => $this->main,
            Course::Dessert => $this->dessert,
        };
    }

    /**
     * Plats présents, dans l'ordre entrée → plat → dessert.
     *
     * @return list<Meal>
     */
    public function dishes(): array
    {
        return array_values(array_filter([$this->starter, $this->main, $this->dessert]));
    }

    /** Premier service présent (pour ouvrir le bon onglet). */
    public function firstCourse(): Course
    {
        foreach ([Course::Main, Course::Starter, Course::Dessert] as $course) {
            if (null !== $this->dish($course)) {
                return $course;
            }
        }

        throw new \LogicException('Repas vide.');
    }

    /** Titre affiché : le plat principal, sinon le premier plat présent. */
    public function title(): string
    {
        return ($this->main ?? $this->dishes()[0])->name;
    }

    /** Plat dont la photo illustre le repas (le plat principal en priorité). */
    public function cover(): Meal
    {
        foreach ([$this->main, $this->starter, $this->dessert] as $dish) {
            if (null !== $dish?->image) {
                return $dish;
            }
        }

        return $this->dishes()[0];
    }

    public function totalMinutes(): int
    {
        return array_sum(array_map(static fn (Meal $dish) => $dish->durationMinutes, $this->dishes()));
    }

    public function servings(): int
    {
        return ($this->main ?? $this->dishes()[0])->servings;
    }
}
