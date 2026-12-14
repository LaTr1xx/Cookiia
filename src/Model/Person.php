<?php

namespace App\Model;

/**
 * Personne affichée avec un avatar à initiale (membres de groupe, famille).
 */
final readonly class Person
{
    /**
     * Utilisateur connecté.
     * POC : en attendant SecurityBundle, c'est une personne fixe.
     */
    public static function currentUser(): self
    {
        return new self('Vous', 'bg-forest-700');
    }

    /**
     * @param string $color classe Tailwind de fond de l'avatar
     */
    public function __construct(
        public string $name,
        public string $color = 'bg-forest-600',
        public ?string $role = null,
    ) {
    }

    public function initial(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }
}
