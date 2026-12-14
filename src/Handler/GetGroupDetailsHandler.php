<?php

namespace App\Handler;

use App\Exception\GroupAccessDeniedException;
use App\Exception\GroupNotFoundException;
use App\Query\GetGroupDetailsQuery;
use App\ReadModel\GroupDetails;
use App\Repository\ConversationRepositoryInterface;
use App\Repository\GroupRepositoryInterface;
use App\Repository\MealPlanRepositoryInterface;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetGroupDetailsHandler
{
    public function __construct(
        private GroupRepositoryInterface $groups,
        private ConversationRepositoryInterface $conversations,
        private MealPlanRepositoryInterface $mealPlans,
        private ClockInterface $clock,
    ) {
    }

    public function __invoke(GetGroupDetailsQuery $query): GroupDetails
    {
        $group = $this->groups->find($query->groupId) ?? throw new GroupNotFoundException();

        // Groupe privé : réservé aux membres (la demande d'intégration doit d'abord être acceptée)
        if ($group->isPrivate() && !$group->isMember) {
            throw new GroupAccessDeniedException();
        }

        $monday = $this->clock->now()->modify('monday this week')->setTime(0, 0);

        return new GroupDetails(
            $group,
            $this->conversations->findMessages($group),
            $this->conversations->cannedReplies(),
            // POC : le planning partagé du groupe est celui de l'utilisateur
            $this->mealPlans->findWeek($monday),
        );
    }
}
