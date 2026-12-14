<?php

namespace App\Repository;

use App\Model\Group;

interface GroupRepositoryInterface
{
    /**
     * Tous les groupes connus (ceux de l'utilisateur et ceux qu'il peut rejoindre).
     *
     * @return list<Group>
     */
    public function findAll(): array;

    public function find(string $id): ?Group;

    public function findByCode(string $code): ?Group;

    public function codeExists(string $code): bool;

    /** Ajoute ou remplace le groupe (même id). */
    public function save(Group $group): void;
}
