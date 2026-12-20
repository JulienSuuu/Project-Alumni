<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\ButtonReturn;

/**
 * Factory chargée de créer un {@see ButtonReturn} adapté au {@see Role} courant
 * afin de conserver le contexte de navigation (page, tri, filtres).
 *
 * Les instances produites sont destinées à être enregistrées en session via
 * {@see Session::setReturnButton()} avant l'affichage d'une vue
 * (ex. profile utilisateur).
 */
#[Factory]
class ButtonFactory
{
    /**
     * Construit le bouton de retour vers la liste des utilisateurs pour le rôle donné.
     *
     * Autorise `AdminSystem`, `PREA` et `Departement` vers l'action `utilisateurs`
     * du contrôleur `hub` en conservant les paramètres de requête ; rejette tout autre contexte.
     *
     * @param Role|null $role Rôle de l'utilisateur courant, ou `null` si non authentifié.
     * @param array<string, mixed> $params Paramètres de requête à préserver (filtres, tri, pagination).
     *
     * @return ButtonReturn Bouton de retour configuré vers la liste des utilisateurs.
     *
     * @throws ForbiddenException Si le rôle ne permet pas d'accéder à la liste des utilisateurs.
     */
    public function createReturnButtonForUserList(?Role $role, array $params): ButtonReturn
    {
        return match ($role) {
            Role::AdminSystem, Role::PREA, Role::Departement => new ButtonReturn('hub', 'utilisateurs', title: 'Retour à la liste', params: $params),
            default => throw new ForbiddenException("Vous n'avez pas les droits d'accès"),
        };
    }

    /**
     * Construit le bouton de retour vers la liste des événements pour le rôle donné.
     *
     * Autorise `AdminSystem`, `PREA`, `Departement` et `Alumni` vers l'action `evenements`
     * du contrôleur `hub` en conservant les paramètres de requête ; rejette tout autre contexte.
     *
     * @param Role|null $role Rôle de l'utilisateur courant, ou `null` si non authentifié.
     * @param array<string, mixed> $params Paramètres de requête à préserver (filtres, tri, pagination).
     *
     * @return ButtonReturn Bouton de retour configuré vers la liste des événements.
     *
     * @throws ForbiddenException Si le rôle ne permet pas d'accéder à la liste des événements.
     */
    public function createReturnButtonForEventList(?Role $role, array $params): ButtonReturn
    {
        return match ($role) {
            Role::AdminSystem, Role::PREA, Role::Departement, Role::Alumni => new ButtonReturn('hub', 'evenements', title: 'Retour à la liste', params: $params),
            default => throw new ForbiddenException("Vous n'avez pas les droits d'accès"),
        };
    }
}
