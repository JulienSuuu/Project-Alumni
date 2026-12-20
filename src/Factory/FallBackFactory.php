<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Services\publication\EventListService;
use WebApp\Services\utilisateur\UserListService;

/**
 * Factory chargée de résoudre la cible de repli ({@see ReturnTarget}) selon le {@see Role}
 * courant lorsqu'une erreur ou une interdiction survient.
 *
 * Les cibles de repli sont destinées à être enregistrées en session via
 * {@see Session::setFallBack()} avant l'accès à une vue afin de conserver
 * le point d'origine de navigation.
 */
#[Factory]
class FallBackFactory
{
    /**
     * Détermine la cible de repli autorisée pour l'accès à la liste des utilisateurs
     * (utilisée notamment par {@see UserListService::recupererListe()}).
     *
     * Seuls les rôles `AdminSystem`, `Departement` et `PREA` disposent d'une redirection
     * vers le hub des utilisateurs ; tout autre contexte est rejeté.
     *
     * @param Role|null $role Rôle de l'utilisateur courant, ou `null` si non authentifié.
     *
     * @return ReturnTarget Cible de repli pointant vers l'action `utilisateurs` du contrôleur `hub`.
     *
     * @throws ForbiddenException Si le rôle ne permet pas d'accéder à la liste des utilisateurs.
     */
    public function createFallBackForUserList(?Role $role): ReturnTarget
    {
        return match ($role) {
            Role::AdminSystem, Role::Departement, Role::PREA => new ReturnTarget('hub', 'utilisateurs'),
            default => throw new ForbiddenException("Vous n'avez pas les droits d'accès à la liste des utilisateurs"),
        };
    }

    /**
     * Détermine la cible de repli autorisée pour l'accès à la liste des événements
     * (utilisée notamment par {@see EventListService::recupererListe()}).
     *
     * Autorise `AdminSystem`, `Departement`, `PREA` et `Alumni` vers le hub des événements ;
     * tout autre contexte déclenche une exception d'accès refusé.
     *
     * @param Role|null $role Rôle de l'utilisateur courant, ou `null` si non authentifié.
     *
     * @return ReturnTarget Cible de repli pointant vers l'action `evenements` du contrôleur `hub`.
     *
     * @throws ForbiddenException Si le rôle ne permet pas d'accéder à la liste des événements.
     */
    public function createFallBackForEventList(?Role $role): ReturnTarget
    {
        return match ($role) {
            Role::AdminSystem, Role::Departement, Role::PREA, Role::Alumni => new ReturnTarget('hub', 'evenements'),
            default => throw new ForbiddenException("Vous n'avez pas les droits d'accès aux événements"),
        };
    }
}
