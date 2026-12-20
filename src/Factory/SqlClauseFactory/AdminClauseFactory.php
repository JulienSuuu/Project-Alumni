<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Modele\DataObject\entity\utilisateur\AdminSysteme;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Factory de clauses SQL `WHERE` pour le rôle administrateur système ({@see Role::AdminSystem}).
 *
 * N'impose aucune restriction de périmètre supplémentaire : toutes les clauses retournées
 * sont vides, laissant la visibilité complète aux requêtes de liste et de candidature.
 *
 * @extends AbstractSqlClauseFactory<AdminSysteme>
 */
#[Factory]
class AdminClauseFactory extends AbstractSqlClauseFactory
{
    /**
     * Indique si cette factory s'applique au rôle administrateur système.
     *
     * @param Role|null $role Rôle de l'utilisateur courant, ou `null` si non authentifié.
     *
     * @return bool `true` uniquement pour {@see Role::AdminSystem}.
     */
    public function supports(?Role $role): bool
    {
        return $role === Role::AdminSystem;
    }

    /**
     * Retourne les clauses `WHERE` de candidature pour un administrateur système (aucune restriction).
     *
     * @param AdminSysteme $user Utilisateur administrateur courant.
     *
     * @return array<string, mixed> Tableau vide (accès non restreint).
     */
    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        return [];
    }

    /**
     * Retourne les clauses `WHERE` de liste d'utilisateurs pour un administrateur système (aucune restriction).
     *
     * @param AdminSysteme $user Utilisateur administrateur courant.
     *
     * @return array<string, mixed> Tableau vide (accès non restreint).
     */
    public function getUserListClauseForUser(Utilisateur $user): array
    {
        return [];
    }

    /**
     * Retourne les clauses `WHERE` de liste d'événements pour un administrateur système (aucune restriction).
     *
     * @param AdminSysteme $user Utilisateur administrateur courant.
     *
     * @return array<string, mixed> Tableau vide (accès non restreint).
     */
    public function getEventListClauseForUser(Utilisateur $user): array
    {
        return [];
    }
}
