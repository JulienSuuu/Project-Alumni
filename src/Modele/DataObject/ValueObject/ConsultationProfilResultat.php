<?php

namespace WebApp\Modele\DataObject\ValueObject;

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

readonly class ConsultationProfilResultat
{
    private function __construct(
        public bool $redirectToSelf,
        public ?string $view,
        public ?Utilisateur $profil,
        public ?string $intermediaire,
    ) {}

    public static function redirectToSelf(): self
    {
        return new self(true, null, null, null);
    }

    public static function renderView(string $view, Utilisateur $profil, string $intermediaire): self
    {
        return new self(false, $view, $profil, $intermediaire);
    }
}