<?php

namespace App\Handler;

use App\Command\UpdateDietaryDefaultsCommand;
use App\Model\Diet;
use App\Repository\ProfileRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'command.bus')]
final readonly class UpdateDietaryDefaultsHandler
{
    public function __construct(private ProfileRepositoryInterface $profile)
    {
    }

    public function __invoke(UpdateDietaryDefaultsCommand $command): void
    {
        $this->profile->saveDietaryDefaults(
            array_map(static fn (string $value) => Diet::from($value), array_values(array_unique($command->diets))),
            trim($command->allergies),
        );
    }
}
