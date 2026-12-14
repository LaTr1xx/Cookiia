<?php

namespace App\Model;

/**
 * Message d'une discussion de groupe.
 */
final readonly class Message
{
    /**
     * @param Person|null $author null = message de l'utilisateur connecté
     * @param Recipe|null $recipe recette partagée dans le message
     */
    public function __construct(
        public ?Person $author,
        public string $text,
        public string $time,
        public ?Recipe $recipe = null,
    ) {
    }

    public function isMine(): bool
    {
        return null === $this->author;
    }
}
