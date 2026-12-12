<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\ButtonReturn;

#[Factory]
class ViewFactory
{

    function createViewForUserProfile(Role $role, Role $target) : array
    {
        $mainView = match ($role) {
            Role::AdminSystem => "Administrateur/affichageCompteUtilisateur.php",
            Role::PREA => "Prea/affichageCompteUtilisateur.php",
            Role::Alumni => "Alumni/affichageCompteUtilisateur.php",
            Role::Departement => "Departement/affichageCompteUtilisateur.php",
        };

        return [$mainView, $this->createViewForTargetProfile($target)];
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

    function createViewForTargetProfile(Role $role) : string {
        return match ($role) {
            Role::Alumni => "Alumni/profil",
            Role::Departement => "Departement/profil",
            default => "utilisateur/profils/profil",
        };

    }

    function createViewForUpdateUser(Role $target) : string{
        return match ($target) {
            Role::Alumni => "Alumni/modifier_profil",
            Role::Departement => "Departement/modifier_profil",
            default => "utilisateur/modifier/formulaire",
        };
    }

    /**
     * @throws ForbiddenException
     */
    function createViewForEventList(Role $role) : string {
        return match ($role) {
            Role::Alumni => "Alumni/evenements_list.php",
            Role::Departement => "Departement/evenements_list.php",
            Role::PREA => "Prea/evenements_list.php",
            Role::AdminSystem => "Administrateur/evenements_list.php",
            default => throw new ForbiddenException("Vous ne pouvez pas accéder à cette page"),
        };
    }

    function createViewForCreateEvent(Role $role) : string {
        return match ($role) {
            Role::PREA => "evenement/creer.php",
            Role::Departement => "evenement/creer.php",
            default => throw new ForbiddenException("Vous ne pouvez pas accéder à cette page"),
        };
    }






}