<?php

namespace App\ReadModel;

use App\Model\Group;

/**
 * Résultat de GetGroupsOverviewQuery : la page Social.
 */
final readonly class GroupsOverview
{
    /**
     * @param list<Group>  $myGroups groupes dont l'utilisateur est membre
     * @param list<Group>  $joinable groupes qu'il peut rejoindre avec un code (démo)
     * @param list<string> $codes    tous les codes existants
     */
    public function __construct(
        public array $myGroups,
        public array $joinable,
        public array $codes,
    ) {
    }
}
