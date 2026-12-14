<?php

namespace App\Handler;

use App\Command\JoinGroupCommand;
use App\Exception\AlreadyGroupMemberException;
use App\Exception\GroupNotFoundException;
use App\Exception\JoinRequestAlreadySentException;
use App\Model\Person;
use App\Repository\GroupRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class JoinGroupHandler
{
    public function __construct(private GroupRepositoryInterface $groups)
    {
    }

    public function __invoke(JoinGroupCommand $command): void
    {
        $group = $this->groups->findByCode($command->code) ?? throw new GroupNotFoundException('Aucun groupe ne correspond à ce code.');

        if ($group->isMember) {
            throw new AlreadyGroupMemberException();
        }

        $me = Person::currentUser();
        if ($group->isPrivate()) {
            if ($group->hasRequestFrom($me->name)) {
                throw new JoinRequestAlreadySentException();
            }
            $this->groups->save($group->withRequest($me));

            return;
        }

        $this->groups->save($group->withCurrentUserJoined());
    }
}
