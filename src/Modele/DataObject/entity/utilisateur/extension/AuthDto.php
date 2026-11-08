<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\extension;

use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\base\SessionUser;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;

class AuthDto implements SessionUser
{
    public EtatUtilisateur $etat;
    readonly public Role $role;
    readonly public \DateTime $derniereConnexion;

    function __construct(readonly public string $id, readonly public string $email, readonly public ?string $password, string|Role $role, string|EtatUtilisateur $etat, string|null $derniereConnexion)
    {
        $this->etat = $etat instanceof EtatUtilisateur
            ? $etat
            : (EtatUtilisateur::tryFrom($etat) ?? throw new \InvalidArgumentException("État utilisateur invalide"));

        $this->role = $role instanceof Role
            ? $role
            : (Role::tryFrom($role) ?? throw new \InvalidArgumentException("Rôle utilisateur invalide"));

        $this->derniereConnexion = $derniereConnexion === null ? date_create() : date_create($derniereConnexion);
    }

    public function updateSession(): void
    {
        Session::getInstance()->updateUserData(
            [
                "id" => $this->id,
                "mail" => $this->email,
                "role" => $this->role,
                "etat" => $this->etat,
            ]
        );
    }
}