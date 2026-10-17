<?php

namespace WebApp\Modele\DataObject;

readonly class AuthDto
{
    public EtatUtilisateur $etat;
    public Role $role;

    function __construct(public string $id, public string $email, public string $password,string $role, string $etat )
    {
        $this->etat = EtatUtilisateur::tryFrom($etat);
        $this->role = Role::tryFrom($role);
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