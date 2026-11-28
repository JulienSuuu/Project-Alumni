<?php

namespace WebApp\Modele\DataObject\ValueObject;

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

readonly class ConsultationProfilResultat
{
    private function __construct(
        public bool $redirectToSelf,
        public ?string $view,
        public ?Utilisateur $profil,
    ) {}

    public static function redirectToSelf(): self
    {
        return new self(true, null, null);
    }

    public static function renderView(string $view, Utilisateur $profil): self
    {
        return new self(false, $view, $profil);
    }
}