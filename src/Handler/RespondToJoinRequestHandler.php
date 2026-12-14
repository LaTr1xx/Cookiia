<?php

namespace App\Handler;

use App\Command\RespondToJoinRequestCommand;
use App\Exception\GroupNotFoundException;
use App\Exception\JoinRequestNotFoundException;
use App\Exception\NotGroupAdminException;
use App\Repository\GroupRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class RespondToJoinRequestHandler
{
    public function __construct(private GroupRepositoryInterface $groups)
    {
    }

    public function __invoke(RespondToJoinRequestCommand $command): void
    {
        $group = $this->groups->find($command->groupId) ?? throw new GroupNotFoundException();

        if (!$group->isAdmin) {
            throw new NotGroupAdminException();
        }
        if (!$group->hasRequestFrom($command->personName)) {
            throw new JoinRequestNotFoundException();
        }

        $this->groups->save($command->accept
            ? $group->withRequestAccepted($command->personName)
            : $group->withoutRequest($command->personName));
    }
}
