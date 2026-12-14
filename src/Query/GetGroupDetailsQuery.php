<?php

namespace App\Query;

/**
 * Détail d'un groupe : discussion, planning partagé, membres, demandes.
 *
 * @throws \App\Exception\GroupNotFoundException      groupe inconnu
 * @throws \App\Exception\GroupAccessDeniedException  groupe privé dont l'utilisateur n'est pas membre
 */
final readonly class GetGroupDetailsQuery
{
    public function __construct(public string $groupId)
    {
    }
}
