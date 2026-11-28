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
            Role::AdminSystem, Role::PREA => "Administrateur/affichageCompteUtilisateur.php",
            Role::Alumni => "Alumni/affichageCompteUtilisateur.php",
            Role::Departement => "Departement/affichageCompteUtilisateur.php",
        };
    }

    /**
     * @throws ForbiddenException
     */
    function createViewForUserList(Role $role) : string {
        return match ($role) {
            Role::AdminSystem => "Administateur/user_list.php",
            Role::PREA => "Prea/user_list.php",
            Role::Departement => "Departement/alumni_list.php",
            default => throw new ForbiddenException("Vous ne pouvez pas accèder à cette page"),
        };
    }




}