<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Pages POC (données de démo, sans base de données).
 */
final class AppPagesTest extends WebTestCase
{
    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function pages(): iterable
    {
        yield 'planning' => ['/planning', 'Mon planning', 'Planning'];
        yield 'recettes' => ['/recettes', 'Recettes', 'Recettes'];
        yield 'favoris' => ['/favoris', 'Mes favoris', 'Favoris'];
        yield 'profil' => ['/profil', 'Profil', 'Profil'];
        yield 'social' => ['/social', 'Social', 'Social'];
    }

    public function testSettingsIsHiddenFromSidebarButStillReachable(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/parametres');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('main h1', 'Paramètres');
        self::assertCount(0, $crawler->filter('aside nav a[href="/parametres"]'));
        self::assertSelectorTextNotContains('aside nav', 'Paramètres');
        self::assertCount(5, $crawler->filter('aside nav a'));
    }

    #[DataProvider('pages')]
    public function testPageRendersWithActiveSidebarLink(string $url, string $title, string $activeNav): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', $url);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('main h1', $title);
        self::assertSelectorTextSame('nav a[aria-current="page"]', $activeNav);
        // Tous les liens de la sidebar pointent vers une vraie page
        self::assertCount(0, $crawler->filter('aside nav a[href="#"]'));
    }

    public function testSidebarNavigatesBetweenPages(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/planning');

        $client->click($crawler->filter('aside nav')->selectLink('Social')->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('main h1', 'Social');
    }

    public function testRecipesPageShowsCardsAndAiGeneration(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/recettes');

        self::assertCount(6, $crawler->filter('[data-recipe-filter-target="item"]'));
        self::assertSelectorTextContains('[data-recipe-filter-target="item"]', 'Pâtes carbonara');
        self::assertSelectorTextContains('[data-recipe-filter-target="item"] .tag', 'Rapide');

        self::assertSelectorTextContains('[data-panel-id="ai"][hidden] h2', 'Génération par IA');
        // Plus de recherche avancée
        self::assertSelectorNotExists('[data-panel-id="search"]');
        self::assertSelectorTextNotContains('main', 'Recherche avancée');

        // Génération IA simulée : bouton branché, écran d'attente et résultats cachés par défaut
        self::assertSelectorExists('[data-panel-id="ai"] button[data-action="panels#close ai-generation#generate"]');
        self::assertSelectorExists('[data-ai-generation-target="loader"][hidden] [data-ai-generation-target="progress"]');
        self::assertCount(3, $crawler->filter('[data-ai-generation-target="results"][hidden] article'));
        self::assertSelectorTextContains('[data-ai-generation-target="results"]', 'Curry coco express');
        $messages = json_decode($crawler->filter('[data-controller~="ai-generation"]')->attr('data-ai-generation-messages-value'), true);
        self::assertContains("On ajuste l'assaisonnement…", $messages);

        // Cœur animé
        self::assertSelectorExists('button[data-controller="pressed"][data-pressed-pop-value="true"]');
    }

    public function testFavoritesPageShowsFavoritesAndCategoriesWithoutCollections(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/favoris');

        self::assertCount(6, $crawler->filter('[data-recipe-filter-target="item"]'));
        self::assertCount(6, $crawler->filter('[data-recipe-filter-target="item"] button[aria-pressed="true"]'));
        self::assertCount(6, $crawler->filter('input[name="category"]'));
        self::assertSelectorTextNotContains('main', 'Mes collections');
        self::assertSelectorNotExists('main aside');
    }

    public function testProfilePageHasMealPreferencesModalAndFamily(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/profil');

        // Deux onglets en haut : "Mon planning par défaut" (ouvert) puis "Paramètres"
        $tabs = $crawler->filter('main [role="tablist"] [role="tab"]');
        self::assertSame(['Mon planning par défaut', 'Paramètres'], $tabs->each(fn ($t) => $t->text()));
        self::assertSame('true', $tabs->eq(0)->attr('aria-selected'));
        $sections = $crawler->filter('main section[role="tabpanel"]');
        self::assertCount(2, $sections);
        self::assertNull($sections->eq(0)->attr('hidden'));
        self::assertNotNull($sections->eq(1)->attr('hidden'));

        // Section 1 : 7 jours x 2 repas
        self::assertCount(14, $sections->eq(0)->filter('[data-panels-id-param="meal-prefs"]'));
        self::assertSelectorExists('[data-panel-id="meal-prefs"][hidden] [role="dialog"]');

        // Section 2 : famille, régime par défaut, allergies par défaut (dans cet ordre)
        self::assertSame(
            ['Gestion de la famille', 'Régime par défaut', 'Allergies par défaut'],
            $sections->eq(1)->filter('h3')->each(fn ($h) => $h->text()),
        );
        self::assertCount(6, $sections->eq(1)->filter('input[type="checkbox"][name="diets[]"]'));
        self::assertSelectorExists('input[name="diets[]"][value="vegetarien"]');
        self::assertCount(1, $sections->eq(1)->filter('input[aria-label="Allergies par défaut"]'));
        self::assertSelectorExists('span[title="Delphine"]');

    }

    public function testSettingsPageHasThreeCategories(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/parametres');

        self::assertCount(3, $crawler->filter('[role="tab"]'));
        self::assertCount(3, $crawler->filter('[role="tabpanel"]'));
        self::assertSelectorTextNotContains('main', 'Préférences alimentaires');
        self::assertSelectorTextContains('[role="tabpanel"][data-panel="account"]', 'Enregistrer les modifications');

        // SSO uniquement : ni email ni mot de passe, compte Google relié
        self::assertSelectorNotExists('main input[type="email"]');
        self::assertSelectorNotExists('main input[type="password"]');
        self::assertSelectorTextContains('[role="tabpanel"][data-panel="account"]', 'Google');
        self::assertSelectorTextContains('[role="tabpanel"][data-panel="privacy"]', 'uniquement la connexion SSO');
    }

    public function testSocialPageHasOnlyGroupsWithCreateAndJoin(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/social');

        // Plus d'amis : uniquement des groupes
        self::assertSelectorTextNotContains('main', 'Mes amis');
        self::assertSelectorTextNotContains('main', 'Ajouter des amis');
        self::assertSelectorNotExists('[data-action="social#remove"]');

        // Deux boutons : Créer et Rejoindre
        self::assertSelectorExists('button[data-panels-id-param="create-group"]');
        self::assertSelectorExists('button[data-panels-id-param="join-group"]');

        // Mes 3 groupes, avec leur visibilité et leur code
        $rows = $crawler->filter('ul[data-social-target="list"] a[href^="/social/groupes/"]');
        self::assertCount(3, $rows);
        self::assertSame(['DUPONT', 'GOURMA', 'PARTAG'], $rows->each(fn ($a) => $a->attr('data-code')));
        self::assertStringContainsString('Privé', $rows->eq(0)->text());
        self::assertStringContainsString('Admin', $rows->eq(0)->text());
        self::assertStringContainsString('2 demandes', $rows->eq(0)->text());
        self::assertStringContainsString('Public', $rows->eq(1)->text());

        // Créer : nom + visibilité public / privé
        self::assertSelectorExists('[data-panel-id="create-group"][hidden] form[data-action="submit->social#create"] input[name="visibility"][value="public"]');
        self::assertSelectorExists('[data-panel-id="create-group"] input[name="visibility"][value="private"][checked]');

        // Rejoindre : code de 6 lettres majuscules
        self::assertSelectorExists('[data-panel-id="join-group"][hidden] input[data-social-target="joinCode"][maxlength="6"][pattern="[A-Z]{6}"]');

        // Annuaire de démo des groupes rejoignables (un public, un privé)
        $joinable = json_decode($crawler->filter('[data-controller~="social"]')->attr('data-social-joinable-value'), true);
        self::assertSame(['BRUNCH', 'VEGGIE'], array_column($joinable, 'code'));
        self::assertSame(['public', 'private'], array_column($joinable, 'visibility'));
        self::assertSame('/social/groupes/brunch-dimanche', $joinable[0]['url']);

        // Tous les codes respectent le format
        $codes = json_decode($crawler->filter('[data-controller~="social"]')->attr('data-social-codes-value'), true);
        self::assertCount(5, $codes);
        foreach ($codes as $code) {
            self::assertMatchesRegularExpression('/^[A-Z]{6}$/', $code);
        }
    }

    public function testGroupPageShowsChatPlanningAndMembers(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/social');
        $crawler = $client->click($crawler->selectLink('Famille Dupont')->link());

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('main h1', 'Famille Dupont');
        // "Social" reste actif dans la sidebar
        self::assertSelectorTextSame('nav a[aria-current="page"]', 'Social');

        // Discussion : messages de démo, recette partagée, formulaire d'envoi simulé
        self::assertSelectorTextContains('[data-group-chat-target="messages"]', 'Qui est partant');
        self::assertSelectorTextContains('[data-group-chat-target="messages"]', 'Ratatouille maison');
        self::assertSelectorExists('form[data-action="submit->group-chat#send"] input[data-group-chat-target="input"]');
        $members = json_decode($crawler->filter('[data-controller="group-chat"]')->attr('data-group-chat-members-value'), true);
        self::assertCount(5, $members);
        self::assertSame(['name' => 'William', 'initial' => 'W', 'color' => 'bg-amber-600'], $members[0]);

        // Planning partagé (7 jours) et membres
        self::assertCount(7, $crawler->filter('main aside li.bg-sage-50.px-3'));
        self::assertSelectorTextContains('main aside', 'Membres (5)');
        self::assertSelectorTextContains('main aside', 'Mamie Jo');

        // Groupe privé administré : code copiable + demandes d'intégration à valider
        self::assertSelectorExists('main button[data-controller="clipboard"][data-clipboard-text-value="DUPONT"]');
        self::assertSelectorTextContains('main', 'Privé');
        self::assertCount(2, $crawler->filter('[data-group-requests-target="request"]'));
        self::assertSelectorExists('[data-group-requests-target="request"] button[data-action="group-requests#accept"][data-group-requests-name-param="Camille"]');
        self::assertSelectorExists('[data-group-requests-target="request"] button[data-action="group-requests#refuse"]');
        self::assertSelectorExists('template[data-group-requests-target="memberTemplate"]');
    }

    public function testPublicGroupHasNoJoinRequests(): void
    {
        $client = static::createClient();
        $client->request('GET', '/social/groupes/amis-gourmands');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('main', 'Public');
        self::assertSelectorTextContains('main', 'GOURMA');
        self::assertSelectorNotExists('[data-group-requests-target="request"]');
        self::assertSelectorTextNotContains('main', "Demandes d'intégration");
    }

    public function testPrivateGroupNotAdministeredHasNoJoinRequests(): void
    {
        $client = static::createClient();
        $client->request('GET', '/social/groupes/cuisine-partage');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('main', 'Privé');
        self::assertSelectorTextNotContains('main', "Demandes d'intégration");
        self::assertSelectorTextContains('main aside', 'un administrateur validera la demande');
    }

    public function testPrivateGroupIsForbiddenToNonMembers(): void
    {
        $client = static::createClient();
        $client->request('GET', '/social/groupes/veggie-lovers');

        self::assertResponseStatusCodeSame(403);
    }

    public function testUnknownGroupReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/social/groupes/inconnu');

        self::assertResponseStatusCodeSame(404);
    }
}
