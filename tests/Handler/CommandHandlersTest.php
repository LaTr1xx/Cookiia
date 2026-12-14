<?php

namespace App\Tests\Handler;

use App\Bus\CommandBusInterface;
use App\Bus\MessengerCommandBus;
use App\Bus\QueryBusInterface;
use App\Command\CreateGroupCommand;
use App\Command\JoinGroupCommand;
use App\Command\RespondToJoinRequestCommand;
use App\Command\ToggleFavoriteCommand;
use App\Command\UpdateDietaryDefaultsCommand;
use App\Exception\AlreadyGroupMemberException;
use App\Exception\GroupNotFoundException;
use App\Exception\JoinRequestAlreadySentException;
use App\Exception\JoinRequestNotFoundException;
use App\Exception\NotGroupAdminException;
use App\Exception\RecipeNotFoundException;
use App\Model\Diet;
use App\Model\Group;
use App\Model\Recipe;
use App\Query\GetFavoriteRecipesQuery;
use App\Query\GetGroupDetailsQuery;
use App\Query\GetGroupsOverviewQuery;
use App\Query\GetProfileQuery;
use App\ReadModel\FavoriteRecipes;
use App\ReadModel\GroupDetails;
use App\ReadModel\GroupsOverview;
use App\ReadModel\ProfileOverview;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Messenger\Exception\ValidationFailedException;

/**
 * Commands envoyées sur le command.bus, résultat vérifié via les Queries du query.bus.
 * Les repositories en mémoire gardent leur état le temps d'un kernel (un test).
 */
final class CommandHandlersTest extends KernelTestCase
{
    private CommandBusInterface $commandBus;
    private QueryBusInterface $queryBus;

    protected function setUp(): void
    {
        self::bootKernel();
        // Aucun contrôleur n'envoie encore de Command : l'alias CommandBusInterface est retiré du conteneur
        // compilé. On enveloppe donc directement le vrai bus Messenger "command.bus" (avec sa validation).
        $this->commandBus = new MessengerCommandBus(self::getContainer()->get('command.bus'));
        $this->queryBus = self::getContainer()->get(QueryBusInterface::class);
    }

    // ---------- CreateGroup ----------

    public function testCreateGroupGeneratesASixUppercaseLetterCodeAndMakesUserAdmin(): void
    {
        $this->commandBus->dispatch(new CreateGroupCommand('cuistots-jeudi', 'Les cuistots du jeudi', Group::VISIBILITY_PUBLIC));

        $group = $this->group('cuistots-jeudi');
        self::assertSame('Les cuistots du jeudi', $group->name);
        self::assertMatchesRegularExpression('/^[A-Z]{6}$/', $group->code);
        self::assertTrue($group->isMember);
        self::assertTrue($group->isAdmin);
        self::assertSame(['Vous'], array_map(static fn ($p) => $p->name, $group->members));
        self::assertContains($group->code, $this->overview()->codes);
    }

    public function testCreateGroupRejectsTooShortName(): void
    {
        $this->expectException(ValidationFailedException::class);

        $this->commandBus->dispatch(new CreateGroupCommand('ab', 'ab'));
    }

    public function testCreateGroupRejectsUnknownVisibility(): void
    {
        $this->expectException(ValidationFailedException::class);

        $this->commandBus->dispatch(new CreateGroupCommand('mon-groupe', 'Mon groupe', 'secret'));
    }

    // ---------- JoinGroup ----------

    public function testJoiningAPublicGroupMakesUserMember(): void
    {
        $this->commandBus->dispatch(new JoinGroupCommand('BRUNCH'));

        $group = $this->group('brunch-dimanche');
        self::assertTrue($group->isMember);
        self::assertSame(5, $group->memberCount());
        self::assertContains('brunch-dimanche', array_map(static fn (Group $g) => $g->id, $this->overview()->myGroups));
    }

    public function testJoiningAPrivateGroupSendsARequestInsteadOfJoining(): void
    {
        $this->commandBus->dispatch(new JoinGroupCommand('VEGGIE'));

        $group = $this->overviewJoinable('veggie-lovers');
        self::assertFalse($group->isMember);
        self::assertTrue($group->hasRequestFrom('Vous'));

        $this->expectException(JoinRequestAlreadySentException::class);
        $this->commandBus->dispatch(new JoinGroupCommand('VEGGIE'));
    }

    public function testJoinRejectsBadlyFormattedCode(): void
    {
        foreach (['brunch', 'BRUN', 'BRUNCH1', 'BRÛNCH'] as $code) {
            try {
                $this->commandBus->dispatch(new JoinGroupCommand($code));
                self::fail(\sprintf('Le code "%s" aurait dû être refusé.', $code));
            } catch (ValidationFailedException $e) {
                self::assertStringContainsString('6 lettres majuscules', (string) $e->getViolations()->get(0)->getMessage());
            }
        }
    }

    public function testJoinUnknownCode(): void
    {
        $this->expectException(GroupNotFoundException::class);

        $this->commandBus->dispatch(new JoinGroupCommand('ZZZZZZ'));
    }

    public function testJoinAGroupUserAlreadyBelongsTo(): void
    {
        $this->expectException(AlreadyGroupMemberException::class);

        $this->commandBus->dispatch(new JoinGroupCommand('DUPONT'));
    }

    // ---------- RespondToJoinRequest ----------

    public function testAdminAcceptsJoinRequest(): void
    {
        $this->commandBus->dispatch(new RespondToJoinRequestCommand('famille-dupont', 'Camille', accept: true));

        $group = $this->group('famille-dupont');
        self::assertFalse($group->hasRequestFrom('Camille'));
        self::assertTrue($group->hasRequestFrom('Hugo'));
        self::assertSame(6, $group->memberCount());
        self::assertContains('Camille', array_map(static fn ($p) => $p->name, $group->members));
    }

    public function testAdminRefusesJoinRequest(): void
    {
        $this->commandBus->dispatch(new RespondToJoinRequestCommand('famille-dupont', 'Hugo', accept: false));

        $group = $this->group('famille-dupont');
        self::assertFalse($group->hasRequestFrom('Hugo'));
        self::assertSame(5, $group->memberCount());
    }

    public function testOnlyAdminsCanRespondToRequests(): void
    {
        $this->expectException(NotGroupAdminException::class);

        $this->commandBus->dispatch(new RespondToJoinRequestCommand('cuisine-partage', 'Camille', accept: true));
    }

    public function testRespondingToUnknownRequest(): void
    {
        $this->expectException(JoinRequestNotFoundException::class);

        $this->commandBus->dispatch(new RespondToJoinRequestCommand('famille-dupont', 'Personne', accept: true));
    }

    // ---------- ToggleFavorite ----------

    public function testToggleFavoriteAddsThenRemoves(): void
    {
        self::assertNotContains('carbonara', $this->favoriteIds());

        $this->commandBus->dispatch(new ToggleFavoriteCommand('carbonara'));
        self::assertContains('carbonara', $this->favoriteIds());

        $this->commandBus->dispatch(new ToggleFavoriteCommand('carbonara'));
        self::assertNotContains('carbonara', $this->favoriteIds());
    }

    public function testToggleUnknownRecipe(): void
    {
        $this->expectException(RecipeNotFoundException::class);

        $this->commandBus->dispatch(new ToggleFavoriteCommand('inconnue'));
    }

    // ---------- UpdateDietaryDefaults ----------

    public function testUpdateDietaryDefaults(): void
    {
        $this->commandBus->dispatch(new UpdateDietaryDefaultsCommand(['vegetarien', 'sans-gluten'], '  arachides, lactose '));

        /** @var ProfileOverview $profile */
        $profile = $this->queryBus->ask(new GetProfileQuery());
        self::assertSame([Diet::Vegetarian, Diet::GlutenFree], $profile->defaultDiets);
        self::assertTrue($profile->hasDefaultDiet(Diet::GlutenFree));
        self::assertFalse($profile->hasDefaultDiet(Diet::Vegan));
        self::assertSame('arachides, lactose', $profile->defaultAllergies);
    }

    public function testUpdateDietaryDefaultsRejectsUnknownDiet(): void
    {
        $this->expectException(ValidationFailedException::class);

        $this->commandBus->dispatch(new UpdateDietaryDefaultsCommand(['carnivore']));
    }

    // ---------- Utilitaires ----------

    private function overview(): GroupsOverview
    {
        return $this->queryBus->ask(new GetGroupsOverviewQuery());
    }

    private function group(string $id): Group
    {
        /** @var GroupDetails $details */
        $details = $this->queryBus->ask(new GetGroupDetailsQuery($id));

        return $details->group;
    }

    private function overviewJoinable(string $id): Group
    {
        foreach ($this->overview()->joinable as $group) {
            if ($group->id === $id) {
                return $group;
            }
        }
        self::fail("Groupe rejoignable $id introuvable.");
    }

    /**
     * @return list<string>
     */
    private function favoriteIds(): array
    {
        /** @var FavoriteRecipes $favorites */
        $favorites = $this->queryBus->ask(new GetFavoriteRecipesQuery());

        return array_map(static fn (Recipe $r) => $r->id, $favorites->recipes);
    }
}
