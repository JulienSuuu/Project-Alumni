<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\extension;

use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;

class AuthDto
{
    public EtatUtilisateur $etat;
    readonly public Role $role;
    readonly public \DateTime $derniereConnexion;

    function __construct(readonly public string $id, readonly public string $email, readonly public ?string $password, string|Role $role, string|EtatUtilisateur $etat, string|null $derniereConnexion)
    {
        $this->etat = EtatUtilisateur::tryFrom($etat) ?? $etat;
        $this->role = Role::tryFrom($role) ?? $role;
        $this->derniereConnexion = $derniereConnexion === null ? date_create() : date_create($derniereConnexion);
    }

    public function updateSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION["utilisateur"] = [
            "id" => $this->id,
            "mail" => $this->email,
            "role" => $this->role,
            "etat" => $this->etat,
        ];
    }
}