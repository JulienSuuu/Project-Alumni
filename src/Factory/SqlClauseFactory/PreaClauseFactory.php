<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Factory\SqlClauseFactory\sanitizer\PreaWhereSanitizer;
use WebApp\Modele\DataObject\entity\utilisateur\AdminPrea;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Factory de clauses SQL `WHERE` pour le rôle PREA ({@see Role::PREA}).
 *
 * Exclut les comptes administrateurs système et PREA de la liste des utilisateurs
 * et délègue l'assainissement des filtres associés à {@see PreaWhereSanitizer}.
 *
 * @extends AbstractSqlClauseFactory<AdminPrea>
 */
#[Factory]
class PreaClauseFactory extends AbstractSqlClauseFactory
{
    /**
     * @param PreaWhereSanitizer $sanitizer Service d'assainissement des critères `WHERE` pour le rôle PREA.
     */
    public function __construct(
        private PreaWhereSanitizer $sanitizer = new PreaWhereSanitizer(),
    ) {}

    /**
     * Indique si cette factory s'applique au rôle PREA.
     *
     * @param Role|null $role Rôle de l'utilisateur courant, ou `null` si non authentifié.
     *
     * @return bool `true` uniquement pour {@see Role::PREA}.
     */
    public function supports(?Role $role): bool
    {
        return $role === Role::PREA;
    }

    /**
     * Retourne les clauses `WHERE` de candidature pour un utilisateur PREA (aucune restriction).
     *
     * @param AdminPrea $user Utilisateur PREA courant.
     *
     * @return array<string, mixed> Tableau vide.
     */
    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        return [];
    }

    /**
     * Retourne la clause `WHERE` excluant les rôles {@see Role::AdminSystem} et {@see Role::PREA}
     * de la liste des utilisateurs.
     *
     * @param AdminPrea $user Utilisateur PREA courant.
     *
     * @return array{not_equals: array{role: list<string|int>}} Clause `not_equals` sur le champ `role`.
     */
    public function getUserListClauseForUser(Utilisateur $user): array
    {
        return [
            'not_equals' => [
                'role' => [Role::AdminSystem->value, Role::PREA->value],
            ],
        ];
    }

    /**
     * Assainit les critères de filtrage de la liste des utilisateurs pour le rôle PREA.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param AdminPrea $user Utilisateur PREA courant.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
     */
    public function sanitizeUserListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $this->sanitizer->sanitizeUserListWhere($whereCriteria, $user);
    }

    /**
     * Retourne les clauses `WHERE` de liste d'événements pour un utilisateur PREA (aucune restriction).
     *
     * @param AdminPrea $user Utilisateur PREA courant.
     *
     * @return array<string, mixed> Tableau vide.
     */
    public function getEventListClauseForUser(Utilisateur $user): array
    {
        return [];
    }
}
