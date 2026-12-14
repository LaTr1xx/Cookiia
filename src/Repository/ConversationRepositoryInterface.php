<?php

namespace App\Repository;

use App\Model\Group;
use App\Model\Message;

interface ConversationRepositoryInterface
{
    /**
     * @return list<Message>
     */
    public function findMessages(Group $group): array;

    /**
     * Réponses possibles dans la discussion simulée (POC).
     *
     * @return list<string>
     */
    public function cannedReplies(): array;
}
