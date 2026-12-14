<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PlanningControllerTest extends WebTestCase
{
    public function testPlanningShowsTheWeekWithMealsAndDetailPanels(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/planning');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Mon planning');

        // 7 jours + la colonne d'en-tête vide
        self::assertCount(8, $crawler->filter('thead th'));
        self::assertSelectorTextContains('thead', 'Lundi');
        self::assertSelectorTextContains('thead', 'Dimanche');

        // 6 repas de démo + 8 créneaux vides
        self::assertCount(6, $crawler->filter('tbody td > button[data-action="panels#open"]'));
        self::assertCount(8, $crawler->filter('tbody button:contains("Ajouter un repas")'));

        // "Planifier" : 8 créneaux vides, chacun avec un repas suggéré caché
        self::assertSelectorExists('main[data-controller="planner"] button[data-action="planner#plan"]');
        self::assertCount(8, $crawler->filter('[data-planner-target="slot"]'));
        self::assertCount(8, $crawler->filter('[data-planner-target="slot"] [data-suggestion][hidden] button[data-action="panels#open"]'));
        self::assertCount(8, $crawler->filter('[data-planner-target="slot"] button[data-empty][data-action="planner#fillOne"]'));
        self::assertSelectorExists('[data-suggestion][data-meal-name="Saumon au miel"]');
        self::assertSelectorExists('[data-planner-target="toast"][hidden] [data-action="planner#undo"]');

        // Un panneau de détail par repas (6 planifiés + 8 suggérés), fermé par défaut
        self::assertCount(14, $crawler->filter('[data-panels-target="panel"][hidden]'));
        self::assertSelectorTextContains('[data-panel-id="suggestion-1-dinner"] h2', 'Saumon au miel');

        // Lundi midi : entrée + plat + dessert, visibles sur la carte et dans le panneau
        $mondayLunch = $crawler->filter('button[data-panels-id-param="0-lunch"]');
        self::assertStringContainsString('Œufs mimosa', $mondayLunch->text());
        self::assertStringContainsString('Pâtes carbonara', $mondayLunch->text());
        self::assertStringContainsString('Salade de fruits', $mondayLunch->text());
        self::assertSelectorTextContains('[data-panel-id="0-lunch"] h2', 'Pâtes carbonara');
        self::assertCount(4, $crawler->filter('[data-panel-id="0-lunch"] [role="tab"]')); // Entrée, Plat, Dessert, Modifier
        self::assertSelectorTextContains('[data-panel-id="0-lunch"] [role="tabpanel"][data-panel="plat"]', '100 g de lardons');
        self::assertSelectorTextContains('[data-panel-id="0-lunch"] [role="tabpanel"][data-panel="entree"]', '4 œufs');
        self::assertSelectorTextContains('[data-panel-id="0-lunch"] [role="tabpanel"][data-panel="dessert"]', '1 kiwi');

        // Mardi midi : pas d'entrée → l'onglet propose d'en ajouter une
        $tuesdayLunch = $crawler->filter('button[data-panels-id-param="1-lunch"]');
        self::assertStringNotContainsString('Entrée', $tuesdayLunch->text());
        self::assertSelectorTextContains('[data-panel-id="1-lunch"] [role="tabpanel"][data-panel="entree"]', "Pas d'entrée pour ce repas");
        // L'onglet ouvert par défaut est le plat
        self::assertSelectorExists('[data-panel-id="1-lunch"] [role="tabpanel"][data-panel="plat"]:not([hidden])');

        // Lien actif dans la sidebar
        self::assertSelectorTextContains('nav a[aria-current="page"]', 'Planning');
    }
}
