<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomeControllerTest extends WebTestCase
{
    public function testHomePageOffersOnlyGoogleSignIn(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Cuisinez, partagez');
        self::assertSelectorTextContains('h2', 'Bienvenue sur Cookiia');

        // Plus de formulaire : ni onglets, ni email, ni mot de passe
        self::assertSelectorNotExists('form');
        self::assertSelectorNotExists('input');
        self::assertSelectorNotExists('[role="tab"]');
        self::assertSelectorTextNotContains('body', 'Inscription');
        self::assertSelectorTextNotContains('body', 'Mot de passe oublié');

        // Seule action : "Continuer avec Google", avec la transition animée
        $google = $crawler->selectLink('Continuer avec Google');
        self::assertCount(1, $google);
        self::assertSame('login-transition#play', $google->attr('data-action'));
        self::assertSelectorExists('[data-login-transition-target="overlay"][hidden] [data-login-transition-target="logo"]');

        // POC : mène au planning (le href reste valable sans JavaScript)
        $client->click($google->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Mon planning');
    }
}
