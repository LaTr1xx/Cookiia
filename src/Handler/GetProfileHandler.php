<?php

namespace App\Handler;

use App\Model\Diet;
use App\Query\GetProfileQuery;
use App\ReadModel\ProfileOverview;
use App\Repository\ProfileRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
final readonly class GetProfileHandler
{
    public function __construct(private ProfileRepositoryInterface $profile)
    {
    }

    public function __invoke(GetProfileQuery $query): ProfileOverview
    {
        return new ProfileOverview(
            $this->profile->findFamilyMembers(),
            Diet::cases(),
            $this->profile->findDefaultDiets(),
            $this->profile->findDefaultAllergies(),
        );
    }
}
