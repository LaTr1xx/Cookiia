<?php

namespace App\Handler;

use App\Model\Group;
use App\Query\GetGroupsOverviewQuery;
use App\ReadModel\GroupsOverview;
use App\Repository\GroupRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetGroupsOverviewHandler
{
    public function __construct(private GroupRepositoryInterface $groups)
    {
    }

    public function __invoke(GetGroupsOverviewQuery $query): GroupsOverview
    {
        $all = $this->groups->findAll();

        return new GroupsOverview(
            array_values(array_filter($all, static fn (Group $g) => $g->isMember)),
            array_values(array_filter($all, static fn (Group $g) => !$g->isMember)),
            array_map(static fn (Group $g) => $g->code, $all),
        );
    }
}
