<?php

namespace App\Repository\InMemory;

use App\Model\Meal;
use App\Model\PlannedMeal;
use App\Model\PlanningDay;
use App\Repository\MealPlanRepositoryInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

/**
 * Planning en mémoire avec des données de démonstration (POC, pas de base de données).
 * À remplacer par un repository Doctrine implémentant la même interface.
 *
 * Chaque repas est décrit par [entrée, plat, dessert] (null = pas de ce service).
 */
#[AsAlias(MealPlanRepositoryInterface::class)]
final class InMemoryMealPlanRepository implements MealPlanRepositoryInterface
{
    public function findWeek(\DateTimeImmutable $monday): array
    {
        // [jour (0 = lundi) => [déjeuner, dîner]]
        $plan = [
            0 => [['oeufs-mimosa', 'carbonara', 'salade-fruits'], [null, 'soupe-legumes', 'yaourt-miel']],
            1 => [[null, 'salade-cesar', 'mousse-chocolat'], null],
            2 => [null, ['carottes-rapees', 'quiche-lorraine', null]],
            3 => [[null, 'poulet-riz-bowl', 'tarte-pommes'], ['salade-bowl', 'wok-legumes', 'fondant-chocolat']],
        ];

        $week = [];
        for ($i = 0; $i < 7; ++$i) {
            [$lunch, $dinner] = $plan[$i] ?? [null, null];
            $week[] = new PlanningDay(
                $monday->modify("+{$i} days"),
                $this->compose("{$i}-lunch", $lunch),
                $this->compose("{$i}-dinner", $dinner),
            );
        }

        return $week;
    }

    public function suggestMeals(array $week): array
    {
        $combos = [
            ['salade-quinoa', 'saumon-miel', 'salade-fruits'],
            [null, 'ratatouille', 'tarte-pommes'],
            ['soupe-legumes', 'curry-legumes', null],
            [null, 'lasagnes', 'mousse-chocolat'],
            ['carottes-rapees', 'pates-champignons', 'yaourt-miel'],
            [null, 'poivrons-farcis', 'creme-brulee'],
            ['oeufs-mimosa', 'curry-coco', null],
            ['salade-bowl', 'saumon-miel', 'fondant-chocolat'],
        ];

        $plan = [];
        $i = 0;
        foreach ($week as $dayIndex => $day) {
            foreach (['lunch', 'dinner'] as $slot) {
                if (null === $day->{$slot}) {
                    $key = "{$dayIndex}-{$slot}";
                    $plan[$key] = $this->compose("suggestion-{$key}", $combos[$i++ % \count($combos)]);
                }
            }
        }

        return $plan;
    }

    /**
     * @param array{0: ?string, 1: ?string, 2: ?string}|null $courses [entrée, plat, dessert]
     */
    private function compose(string $id, ?array $courses): ?PlannedMeal
    {
        if (null === $courses) {
            return null;
        }
        $dishes = $this->dishes();
        [$starter, $main, $dessert] = $courses;

        return new PlannedMeal(
            $id,
            null !== $starter ? $dishes[$starter] : null,
            null !== $main ? $dishes[$main] : null,
            null !== $dessert ? $dishes[$dessert] : null,
        );
    }

    /**
     * @return array<string, Meal>
     */
    private function dishes(): array
    {
        $dishes = [
            // ---------- Entrées ----------
            new Meal('oeufs-mimosa', 'Œufs mimosa', null, 15, 2, 'Facile',
                ['4 œufs', '2 c. à s. de mayonnaise', 'Ciboulette', 'Sel, poivre'],
                ['Faites cuire les œufs 10 min puis écalez-les.', 'Mélangez les jaunes avec la mayonnaise.', 'Garnissez les blancs et parsemez de ciboulette.']),
            new Meal('carottes-rapees', 'Carottes râpées', null, 10, 2, 'Facile',
                ['3 carottes', '1 citron', "Huile d'olive", 'Persil'],
                ['Râpez les carottes.', "Assaisonnez avec le citron et l'huile d'olive.", 'Parsemez de persil.']),
            new Meal('salade-quinoa', 'Salade quinoa', 'images/recipes/salade-quinoa.jpg', 15, 2, 'Facile',
                ['150 g de quinoa', '1 concombre', 'Tomates cerises', 'Feta', 'Vinaigrette citron'],
                ['Faites cuire le quinoa et laissez-le refroidir.', 'Coupez les légumes et la feta.', 'Mélangez le tout avec la vinaigrette.']),
            new Meal('salade-bowl', 'Salade bowl estivale', 'images/recipes/salade-bowl.jpg', 15, 2, 'Facile',
                ['Mesclun', 'Radis', 'Maïs', 'Tomates', 'Vinaigrette'],
                ['Lavez et coupez les légumes.', 'Dressez dans des bols.', 'Arrosez de vinaigrette au moment de servir.']),
            new Meal('soupe-legumes', 'Soupe de légumes', 'images/meals/soupe-legumes.jpg', 20, 4, 'Facile',
                ['2 poireaux', '3 carottes', '2 pommes de terre', '1 L de bouillon', 'Crème fraîche'],
                ['Épluchez et coupez les légumes.', 'Faites-les cuire 20 min dans le bouillon.', 'Mixez et ajoutez une cuillère de crème.']),

            // ---------- Plats ----------
            new Meal('carbonara', 'Pâtes carbonara', 'images/meals/carbonara.jpg', 25, 2, 'Facile',
                ['200 g de pâtes', '100 g de lardons', "2 jaunes d'œufs", '50 g de parmesan', 'Poivre, sel'],
                [
                    'Faites cuire les pâtes selon les instructions du paquet.',
                    'Faites revenir les lardons dans une poêle.',
                    "Mélangez les jaunes d'œufs avec le parmesan et poivrez.",
                    'Ajoutez les pâtes et mélangez bien.',
                ]),
            new Meal('salade-cesar', 'Salade César', 'images/meals/salade-cesar.jpg', 15, 2, 'Facile',
                ['1 laitue romaine', '1 blanc de poulet', '40 g de parmesan', 'Croûtons', 'Sauce César'],
                ['Faites griller le poulet puis coupez-le en lamelles.', 'Lavez et coupez la salade.', 'Ajoutez le poulet, les croûtons et le parmesan.', 'Nappez de sauce César au moment de servir.']),
            new Meal('poulet-riz-bowl', 'Poulet riz bowl', 'images/meals/poulet-riz-bowl.jpg', 30, 2, 'Facile',
                ['150 g de riz', '2 blancs de poulet', '2 carottes', '1 brocoli', 'Sauce soja'],
                ['Faites cuire le riz.', 'Faites dorer le poulet coupé en dés.', 'Faites cuire les légumes à la vapeur.', 'Dressez dans des bols et arrosez de sauce soja.']),
            new Meal('quiche-lorraine', 'Quiche lorraine', 'images/meals/quiche-lorraine.jpg', 40, 4, 'Moyen',
                ['1 pâte brisée', '200 g de lardons', '3 œufs', '20 cl de crème', 'Muscade'],
                ['Préchauffez le four à 180 °C.', 'Faites revenir les lardons.', 'Battez les œufs avec la crème et la muscade.', 'Garnissez la pâte et enfournez 30 min.']),
            new Meal('wok-legumes', 'Wok légumes', 'images/meals/wok-legumes.jpg', 25, 2, 'Facile',
                ['1 poivron', '1 courgette', '100 g de pois gourmands', 'Nouilles', 'Sauce soja, gingembre'],
                ['Coupez les légumes en lanières.', 'Faites-les sauter à feu vif dans le wok.', 'Ajoutez les nouilles cuites et la sauce.']),
            new Meal('saumon-miel', 'Saumon au miel', 'images/recipes/saumon-miel.jpg', 20, 2, 'Facile',
                ['2 pavés de saumon', '2 c. à s. de miel', '2 c. à s. de sauce soja', '1 citron', 'Riz basmati'],
                ['Mélangez le miel, la sauce soja et le jus de citron.', 'Faites dorer le saumon 3 min de chaque côté.', 'Nappez de sauce et laissez caraméliser 2 min.', 'Servez avec le riz.']),
            new Meal('ratatouille', 'Ratatouille maison', 'images/recipes/ratatouille.jpg', 40, 4, 'Moyen',
                ['1 aubergine', '2 courgettes', '1 poivron', '3 tomates', 'Herbes de Provence'],
                ['Coupez tous les légumes en dés.', "Faites-les revenir séparément dans l'huile d'olive.", 'Réunissez-les, ajoutez les herbes et laissez mijoter 25 min.']),
            new Meal('curry-legumes', 'Curry de légumes', 'images/recipes/curry-legumes.jpg', 30, 4, 'Facile',
                ['400 g de pois chiches', '1 patate douce', '20 cl de lait de coco', 'Pâte de curry', 'Riz'],
                ['Faites revenir la pâte de curry 1 min.', 'Ajoutez la patate douce en dés et le lait de coco.', 'Laissez cuire 20 min puis ajoutez les pois chiches.', 'Servez avec le riz.']),
            new Meal('lasagnes', 'Lasagnes végétariennes', 'images/recipes/lasagnes.jpg', 45, 4, 'Moyen',
                ['Feuilles de lasagnes', '2 courgettes', '500 g de sauce tomate', 'Béchamel', 'Mozzarella'],
                ['Faites revenir les courgettes en rondelles.', 'Alternez pâtes, légumes, sauce tomate et béchamel.', 'Terminez par la mozzarella et enfournez 30 min à 180 °C.']),
            new Meal('pates-champignons', 'Pâtes crémeuses aux champignons', 'images/recipes/pates-champignons.jpg', 25, 2, 'Facile',
                ['200 g de pâtes', '250 g de champignons', '20 cl de crème', "1 gousse d'ail", 'Persil'],
                ['Faites cuire les pâtes.', "Faites revenir les champignons avec l'ail.", 'Ajoutez la crème, puis les pâtes et le persil.']),
            new Meal('poivrons-farcis', 'Poivrons farcis', 'images/recipes/poivrons-farcis.jpg', 40, 4, 'Moyen',
                ['4 poivrons', '150 g de boulgour', '1 oignon', 'Sauce tomate', 'Fromage râpé'],
                ['Faites cuire le boulgour.', "Mélangez-le avec l'oignon revenu et la sauce tomate.", 'Garnissez les poivrons, parsemez de fromage et enfournez 25 min.']),
            new Meal('curry-coco', 'Curry de légumes au lait de coco', 'images/recipes/curry-coco.jpg', 30, 4, 'Moyen',
                ['2 carottes', '1 brocoli', '40 cl de lait de coco', 'Curry jaune', 'Coriandre'],
                ['Faites revenir les légumes avec le curry.', 'Ajoutez le lait de coco et laissez mijoter 20 min.', 'Parsemez de coriandre avant de servir.']),

            // ---------- Desserts ----------
            new Meal('salade-fruits', 'Salade de fruits', null, 10, 2, 'Facile',
                ['1 pomme', '1 orange', '1 kiwi', 'Quelques fraises', 'Menthe'],
                ['Épluchez et coupez les fruits.', 'Mélangez-les avec quelques feuilles de menthe.', 'Servez bien frais.']),
            new Meal('yaourt-miel', 'Yaourt au miel et noix', null, 5, 2, 'Facile',
                ['2 yaourts grecs', '2 c. à s. de miel', 'Noix concassées'],
                ['Versez le yaourt dans des coupelles.', 'Ajoutez le miel et les noix.']),
            new Meal('mousse-chocolat', 'Mousse au chocolat', null, 20, 4, 'Moyen',
                ['200 g de chocolat noir', '6 œufs', '1 pincée de sel'],
                ['Faites fondre le chocolat.', 'Montez les blancs en neige avec le sel.', 'Incorporez les jaunes au chocolat puis les blancs délicatement.', 'Réservez 3 h au frais.']),
            new Meal('tarte-pommes', 'Tarte aux pommes', null, 45, 6, 'Moyen',
                ['1 pâte brisée', '5 pommes', '40 g de sucre', '30 g de beurre'],
                ['Disposez les pommes en lamelles sur la pâte.', 'Saupoudrez de sucre et ajoutez le beurre en morceaux.', 'Enfournez 35 min à 190 °C.']),
            new Meal('fondant-chocolat', 'Fondant au chocolat', 'images/collections/week-end.jpg', 30, 6, 'Moyen',
                ['200 g de chocolat noir', '150 g de beurre', '4 œufs', '100 g de sucre', '50 g de farine'],
                ['Faites fondre le chocolat avec le beurre.', 'Ajoutez les œufs, le sucre puis la farine.', 'Enfournez 20 min à 180 °C : le cœur doit rester fondant.']),
            new Meal('creme-brulee', 'Crème brûlée', null, 50, 4, 'Moyen',
                ['50 cl de crème', '5 jaunes d\'œufs', '80 g de sucre', '1 gousse de vanille', 'Cassonade'],
                ['Mélangez la crème vanillée, les jaunes et le sucre.', 'Faites cuire 45 min à 100 °C.', 'Saupoudrez de cassonade et caramélisez au chalumeau.']),
        ];

        $byId = [];
        foreach ($dishes as $dish) {
            $byId[$dish->id] = $dish;
        }

        return $byId;
    }
}
