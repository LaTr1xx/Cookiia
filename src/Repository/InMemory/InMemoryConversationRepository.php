<?php

namespace App\Repository\InMemory;

use App\Model\Group;
use App\Model\Message;
use App\Repository\ConversationRepositoryInterface;
use App\Repository\RecipeRepositoryInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

/**
 * Discussions de démonstration, construites avec les membres du groupe (POC).
 */
#[AsAlias(ConversationRepositoryInterface::class)]
final readonly class InMemoryConversationRepository implements ConversationRepositoryInterface
{
    public function __construct(private RecipeRepositoryInterface $recipes)
    {
    }

    public function findMessages(Group $group): array
    {
        // Pas assez de membres pour la discussion de démo (ex. groupe tout juste créé)
        if ($group->memberCount() < 3) {
            return [];
        }
        [$a, $b, $c] = $group->members;

        return [
            new Message($a, 'Salut tout le monde ! Qui est partant pour un repas ensemble ce week-end ?', '09:12'),
            new Message($b, 'Moi ! Je peux m\'occuper du dessert 🍰', '09:15'),
            new Message(null, 'Super ! J\'ai ajouté une quiche lorraine au planning du groupe pour samedi midi.', '09:20'),
            new Message($c, 'Je vous partage ma recette préférée, ça irait parfaitement en accompagnement :', '09:34', $this->recipes->find('ratatouille')),
            new Message($a, 'Validé 👍 Je m\'occupe des courses, je mets tout dans la liste.', '10:02'),
        ];
    }

    public function cannedReplies(): array
    {
        return [
            'Bonne idée !',
            'Je valide 👍',
            'Miam, ça donne faim 😋',
            'Je m\'en occupe.',
            'On pourrait aussi tester le curry coco ?',
            'Parfait, je l\'ajoute au planning.',
        ];
    }
}
