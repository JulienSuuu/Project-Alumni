<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\sanitizer;

use WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\traits\ForbiddenDepartementTraits;
use WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\traits\ForbiddenRoleTraits;
use WebApp\Modele\DataObject\enum\Role;

class DepartementWhereSanitizer
{
    use ForbiddenDepartementTraits;
    use ForbiddenRoleTraits;

    /**
     * Nettoie les critères WHERE selon les rôles interdits et impose le département autorisé si défini.
     *
     * @param array<string, array<string, mixed>> $whereCriteria
     * @param list<Role> $forbiddenRoles
     * @return array<string, array<string, mixed>>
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