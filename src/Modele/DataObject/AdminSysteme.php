<?php

namespace WebApp\Modele\DataObject;

class AdminSysteme extends Utilisateur
{
    public function __construct(string $id, string $nom, string $prenom, string $dateNaissance, string $mail, string $motDePasse, string $role, string $etat, ?string $nomUsage, ?string $numeroTelephone, ?string $emailSecondaire, ?string $photoprofil)
    {parent::__construct($id, $nom, $prenom, $dateNaissance, $mail, $motDePasse, $role, $etat, $nomUsage, $numeroTelephone, $emailSecondaire, $photoprofil);}


    function getDetails(): array
    {
        return [];
    }
}