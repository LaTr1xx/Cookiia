<?php

namespace App\Handler;

use App\Command\CreateGroupCommand;
use App\Model\Group;
use App\Model\Person;
use App\Repository\GroupRepositoryInterface;
use App\Service\GroupCodeGenerator;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class CreateGroupHandler
{
    public function __construct(
        private GroupRepositoryInterface $groups,
        private GroupCodeGenerator $codeGenerator,
    ) {
    }

    public function __invoke(CreateGroupCommand $command): void
    {
        $this->groups->save(new Group(
            id: $command->groupId,
            code: $this->codeGenerator->generate(),
            name: trim($command->name),
            icon: 'lucide:users-round',
            visibility: $command->visibility,
            members: [Person::currentUser()],
            isMember: true,
            isAdmin: true,
        ));
    }
}
