<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Factory\SqlClauseFactory\sanitizer\DepartementWhereSanitizer;
use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Factory de clauses SQL `WHERE` pour le rôle Département ({@see Role::Departement}).
 *
 * Restreint l'accès aux candidatures, utilisateurs et événements/offres au périmètre départemental
 * de l'{@see AdminDepartement} courant, et délègue le nettoyage des filtres à
 * {@see DepartementWhereSanitizer}.
 *
 * @extends AbstractSqlClauseFactory<AdminDepartement>
 */
#[Factory]
class DepartementClauseFactory extends AbstractSqlClauseFactory
{
    /**
     * @param DepartementWhereSanitizer $sanitizer Service d'assainissement des critères `WHERE` pour le périmètre départemental.
     */
    public function __construct(
        private DepartementWhereSanitizer $sanitizer
    ) {}

    /**
     * Indique si cette factory s'applique au rôle Département.
     *
     * @param Role|null $role Rôle de l'utilisateur courant, ou `null` si non authentifié.
     *
     * @return bool `true` uniquement pour {@see Role::Departement}.
     */
    public function supports(?Role $role): bool
    {
        return $role === Role::Departement;
    }

    /**
     * Retourne la clause `WHERE` restreignant les candidatures au département principal.
     *
     * @param AdminDepartement $user Administrateur de département courant.
     *
     * @return array{nomdepartement: string} Clause de filtrage sur le nom de département.
     */
    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        return ['nomdepartement' => $user->getNamedDepartements()[0]];
    }

    /**
     * Retourne la clause `WHERE` restreignant la liste des utilisateurs aux départements gérés.
     *
     * @param AdminDepartement $user Administrateur de département courant.
     *
     * @return array{any: array{departements_liste: list<string>}} Clause `any` sur la liste des départements.
     */
    public function getUserListClauseForUser(Utilisateur $user): array
    {
        return [
            'any' => [
                'departements_liste' => $user->getNamedDepartements(),
            ],
        ];
    }

    /**
     * Assainit les critères de filtrage de la liste des utilisateurs pour un département.
     *
     * Force le périmètre départemental autorisé et interdit le filtrage vers les rôles
     * privilégiés (`Departement`, `PREA`, `AdminSystem`).
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param AdminDepartement $user Administrateur de département courant.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
     */
    public function sanitizeUserListWhere(array $whereCriteria, Utilisateur $user): array
    {
        $departements = $user->getNamedDepartements();
        $allowedDepartement = $departements[0] ?? null;

        return $this->sanitizer->sanitize(
            whereCriteria: $whereCriteria,
            allowedDepartement: $allowedDepartement,
            forbiddenRoles: [Role::Departement, Role::PREA, Role::AdminSystem],
            departementFilterKey: 'departements',
        );
    }

    /**
     * Assainit les critères de filtrage de la liste des candidatures selon le département principal.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param AdminDepartement $user Administrateur de département courant.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
     */
    public function sanitizeCandidatureListWhere(array $whereCriteria, Utilisateur $user): array
    {
        $departements = $user->getNamedDepartements();
        $allowedDepartement = $departements[0] ?? null;

        return $this->sanitizer->sanitize(
            whereCriteria: $whereCriteria,
            allowedDepartement: $allowedDepartement,
        );
    }

    /**
     * Assainit les critères de filtrage de la liste des événements selon le département principal.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères bruts structurés par opérateur et champ.
     * @param AdminDepartement $user Administrateur de département courant.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
     */
    public function sanitizeEventListWhere(array $whereCriteria, Utilisateur $user): array
    {
        $departements = $user->getNamedDepartements();
        $allowedDepartement = $departements[0] ?? null;

        return $this->sanitizer->sanitize(
            whereCriteria: $whereCriteria,
            allowedDepartement: $allowedDepartement,
        );
    }

    /**
     * Retourne la clause `WHERE` restreignant les événements aux départements rattachés.
     *
     * @param AdminDepartement $user Administrateur de département courant.
     *
     * @return array{exists: array{departements: list<string>}} Clause `exists` sur les départements autorisés.
     */
    public function getEventListClauseForUser(Utilisateur $user): array
    {
        return [
            'exists' => [
                'departements' => $user->getNamedDepartements(),
            ],
        ];
    }
}
