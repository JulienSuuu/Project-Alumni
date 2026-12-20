<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Factory chargée de résoudre les chemins de vues et titres d'affichage
 * selon le {@see Role} de l'utilisateur courant et, le cas échéant, le rôle cible.
 */
#[Factory]
class ViewFactory
{
    /**
     * Résout le couple de vues pour l'affichage d'un profil utilisateur.
     *
     * @param Role $role Rôle de l'utilisateur consultant le profil.
     * @param Role $target Rôle de l'utilisateur dont le profil est consulté.
     *
     * @return array{0: string, 1: string} Tuple `[vuePrincipale, vueProfilCible]`.
     */
    public function createViewForUserProfile(Role $role, Role $target): array
    {
        $mainView = match ($role) {
            Role::AdminSystem => 'Administrateur/affichageCompteUtilisateur.php',
            Role::PREA => 'Prea/affichageCompteUtilisateur.php',
            Role::Alumni => 'Alumni/affichageCompteUtilisateur.php',
            Role::Departement => 'Departement/affichageCompteUtilisateur.php',
        };

        return [$mainView, $this->createViewForTargetProfile($target)];
    }

    /**
     * Résout la vue et le titre de page pour la liste des utilisateurs selon le rôle.
     *
     * @param Role $role Rôle de l'utilisateur courant.
     *
     * @return array{0: string, 1: string} Tuple `[cheminVue, titrePage]`.
     *
     * @throws ForbiddenException Si le rôle n'est pas autorisé à consulter la liste.
     */
    public function createViewForUserList(Role $role): array
    {
        return match ($role) {
            Role::AdminSystem => ['Administrateur/user_list.php', 'Liste des utilisateurs'],
            Role::PREA => ['Prea/user_list.php', 'Liste des utilisateurs'],
            Role::Departement => ['Departement/alumni_list.php', 'Liste des Alumnis'],
            default => throw new ForbiddenException("Vous ne pouvez pas accèder à cette page"),
        };
    }

    /**
     * Résout le chemin de la vue partielle/interne correspondant au profil cible.
     *
     * @param Role $role Rôle du profil cible.
     *
     * @return string Chemin relatif de la vue de profil.
     */
    public function createViewForTargetProfile(Role $role): string
    {
        return match ($role) {
            Role::Alumni => 'Alumni/profil',
            Role::Departement => 'Departement/profil',
            default => 'utilisateur/profils/profil',
        };
    }

    /**
     * Résout le chemin du formulaire de modification d'un utilisateur selon son rôle.
     *
     * @param Role $target Rôle de l'utilisateur à modifier.
     *
     * @return string Chemin relatif de la vue de modification.
     */
    public function createViewForUpdateUser(Role $target): string
    {
        return match ($target) {
            Role::Alumni => 'Alumni/modifier_profil',
            Role::Departement => 'Departement/modifier_profil',
            default => 'utilisateur/modifier/formulaire',
        };
    }

    /**
     * Résout la vue de liste des événements autorisée pour le rôle donné.
     *
     * @param Role $role Rôle de l'utilisateur courant.
     *
     * @return string Chemin relatif de la vue de liste des événements.
     *
     * @throws ForbiddenException Si le rôle n'est pas autorisé à consulter les événements.
     */
    public function createViewForEventList(Role $role): string
    {
        return match ($role) {
            Role::Alumni => 'Alumni/evenements_list.php',
            Role::Departement => 'Departement/evenements_list.php',
            Role::PREA => 'Prea/evenements_list.php',
            Role::AdminSystem => 'Administrateur/evenements_list.php',
            default => throw new ForbiddenException("Vous ne pouvez pas accéder à cette page"),
        };
    }

    /**
     * Résout la vue de création d'événement selon le rôle courant.
     *
     * @param Role $role Rôle de l'utilisateur courant.
     *
     * @return string Chemin relatif de la vue de création d'événement.
     *
     * @throws ForbiddenException Si le rôle ne peut pas créer d'événement.
     */
    public function createViewForCreateEvent(Role $role): string
    {
        return match ($role) {
            Role::PREA, Role::Departement => 'evenement/creer.php',
            default => throw new ForbiddenException("Vous ne pouvez pas accéder à cette page"),
        };
    }
}
