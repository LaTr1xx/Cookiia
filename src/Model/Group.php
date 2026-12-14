<?php

namespace App\Model;

final readonly class Group
{
    public const VISIBILITY_PUBLIC = 'public';
    public const VISIBILITY_PRIVATE = 'private';

    /** Code d'invitation : exactement 6 lettres majuscules. */
    public const CODE_PATTERN = '[A-Z]{6}';

    /**
     * @param string       $code       code pour rejoindre le groupe, ex. "DUPONT"
     * @param string       $visibility public (on rejoint directement) | private (demande à valider)
     * @param list<Person> $members
     * @param bool         $isMember   l'utilisateur connecté fait partie du groupe
     * @param bool         $isAdmin    l'utilisateur connecté administre le groupe
     * @param list<Person> $requests   demandes d'intégration en attente (groupes privés)
     */
    public function __construct(
        public string $id,
        public string $code,
        public string $name,
        public string $icon,
        public string $visibility,
        public array $members,
        public bool $isMember = true,
        public bool $isAdmin = false,
        public array $requests = [],
    ) {
        if (1 !== preg_match('/^'.self::CODE_PATTERN.'$/', $code)) {
            throw new \InvalidArgumentException(\sprintf('Le code de groupe "%s" doit contenir exactement 6 lettres majuscules.', $code));
        }
        if (!\in_array($visibility, [self::VISIBILITY_PUBLIC, self::VISIBILITY_PRIVATE], true)) {
            throw new \InvalidArgumentException(\sprintf('Visibilité de groupe inconnue : "%s".', $visibility));
        }
    }

    public function isPrivate(): bool
    {
        return self::VISIBILITY_PRIVATE === $this->visibility;
    }

    public function hasRequestFrom(string $name): bool
    {
        foreach ($this->requests as $request) {
            if ($request->name === $name) {
                return true;
            }
        }

        return false;
    }

    // ---------- Modifications (le modèle est immuable : chaque méthode renvoie un nouveau groupe) ----------

    /** L'utilisateur connecté rejoint le groupe. */
    public function withCurrentUserJoined(): self
    {
        return $this->copy(members: [...$this->members, Person::currentUser()], isMember: true);
    }

    public function withRequest(Person $person): self
    {
        return $this->copy(requests: [...$this->requests, $person]);
    }

    /** Accepte la demande : la personne passe des demandes aux membres. */
    public function withRequestAccepted(string $name): self
    {
        $person = null;
        foreach ($this->requests as $request) {
            if ($request->name === $name) {
                $person = $request;
            }
        }

        return null === $person ? $this : $this->withoutRequest($name)->copy(members: [...$this->members, $person]);
    }

    public function withoutRequest(string $name): self
    {
        return $this->copy(requests: array_values(array_filter($this->requests, static fn (Person $p) => $p->name !== $name)));
    }

    /**
     * @param list<Person>|null $members
     * @param list<Person>|null $requests
     */
    private function copy(?array $members = null, ?bool $isMember = null, ?array $requests = null): self
    {
        return new self(
            $this->id,
            $this->code,
            $this->name,
            $this->icon,
            $this->visibility,
            $members ?? $this->members,
            $isMember ?? $this->isMember,
            $this->isAdmin,
            $requests ?? $this->requests,
        );
    }

    public function memberCount(): int
    {
        return \count($this->members);
    }
}
