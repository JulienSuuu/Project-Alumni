<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer;

use WebApp\Factory\SqlClauseFactory\traits\ForbiddenDepartementTraits;
use WebApp\Factory\SqlClauseFactory\traits\ForbiddenRoleTraits;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Service d'assainissement des critères SQL `WHERE` pour le périmètre départemental.
 *
 * Combine {@see ForbiddenDepartementTraits} et {@see ForbiddenRoleTraits} afin
 * d'appliquer dynamiquement les exclusions de rôles et la protection du département
 * autorisé configurées par {@see \WebApp\Factory\SqlClauseFactory\DepartementClauseFactory}.
 */
class DepartementWhereSanitizer
{
    use ForbiddenDepartementTraits;
    use ForbiddenRoleTraits;

    /**
     * Nettoie les critères `WHERE` selon les rôles interdits et protège le département autorisé si défini.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères `WHERE` structurés par opérateur et champ.
     * @param string|int|null $allowedDepartement Identifiant ou nom du département autorisé, ou `null` si non contraint.
     * @param list<Role> $forbiddenRoles Liste des rôles à exclure des filtres `equals` et `not_equals`.
     * @param string $departementFilterKey Clé de champ département utilisée dans `not_equals` (par défaut `'nom_departement'`).
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
     */
    public function sanitize(
        array $whereCriteria,
        string|int|null $allowedDepartement = null,
        array $forbiddenRoles = [],
        string $departementFilterKey = 'nom_departement',
    ): array {
        if ($forbiddenRoles !== []) {
            $whereCriteria = $this->applyForbiddenRoles($whereCriteria, $forbiddenRoles);
        }

        if ($allowedDepartement !== null && trim((string) $allowedDepartement) !== '') {
            $whereCriteria = $this->applyAllowedDepartement(
                $whereCriteria,
                $allowedDepartement,
                $departementFilterKey,
            );
        }

        return $whereCriteria;
    }
}
