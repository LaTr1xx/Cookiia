<?php

namespace App\ReadModel;

use App\Model\Group;
use App\Model\Message;
use App\Model\PlanningDay;

/**
 * Résultat de GetGroupDetailsQuery : la page d'un groupe.
 */
final readonly class GroupDetails
{
    /**
     * @param list<Message>     $messages
     * @param list<string>      $replies  réponses de la discussion simulée
     * @param list<PlanningDay> $week     planning partagé du groupe
     */
    public function __construct(
        public Group $group,
        public array $messages,
        public array $replies,
        public array $week,
    ) {
    }
}
