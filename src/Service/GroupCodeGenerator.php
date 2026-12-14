<?php

namespace App\Service;

use App\Repository\GroupRepositoryInterface;

/**
 * Génère un code d'invitation de groupe unique : 6 lettres majuscules (ex. "DUPONT").
 */
final readonly class GroupCodeGenerator
{
    private const LETTERS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const LENGTH = 6;

    public function __construct(private GroupRepositoryInterface $groups)
    {
    }

    public function generate(): string
    {
        do {
            $code = '';
            for ($i = 0; $i < self::LENGTH; ++$i) {
                $code .= self::LETTERS[random_int(0, \strlen(self::LETTERS) - 1)];
            }
        } while ($this->groups->codeExists($code));

        return $code;
    }
}
