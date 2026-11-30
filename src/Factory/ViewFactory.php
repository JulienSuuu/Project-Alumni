<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\ButtonReturn;

#[Factory]
class ViewFactory
{

    function createViewForUserProfile(Role $role) : string
    {
        return match ($role) {
            Role::AdminSystem => "Administrateur/affichageCompteUtilisateur.php",
            Role::PREA => "Prea/affichageCompteUtilisateur.php",
            Role::Alumni => "Alumni/affichageCompteUtilisateur.php",
            Role::Departement => "Departement/affichageCompteUtilisateur.php",
        };
    }

    /**
     * @return array<string, string>
     * @throws ForbiddenException
     */
    function createViewForUserList(Role $role) : array {
        return match ($role) {
            Role::AdminSystem => ["Administrateur/user_list.php", 'Liste des utilisateurs'],
            Role::PREA => ["Prea/user_list.php", 'Liste des utilisateurs'],
            Role::Departement => ["Departement/alumni_list.php", 'Liste des Alumnis'],
            default => throw new ForbiddenException("Vous ne pouvez pas accèder à cette page"),
        };
    }




}