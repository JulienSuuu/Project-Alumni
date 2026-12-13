<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\sanitizer;

use WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\traits\ForbiddenDepartementTraits;
use WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\traits\ForbiddenEtatTraits;
use WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\traits\ForbiddenRoleTraits;
use WebApp\Modele\DataObject\enum\EtatPublication;
use WebApp\Modele\DataObject\enum\Role;

class AlumniWhereSanitizer
{
    use ForbiddenDepartementTraits;
    use ForbiddenRoleTraits;
    use ForbiddenEtatTraits;

    private const array FORBIDDEN_ROLES = [
        Role::AdminSystem,
        Role::PREA,
        Role::Departement,
    ];

    private const array FORBIDDEN_ETATS = [
        EtatPublication::CLOTURE,
        EtatPublication::FERME
    ];

    /**
     * Nettoie les critères WHERE selon les rôles interdits et impose le département autorisé si défini.
     *
     * @param array<string, array<string, mixed>> $whereCriteria
     * @return array<string, array<string, mixed>>
     */
    public function sanitize(
        array $whereCriteria,
        string|int|null $allowedDepartement,
        string $departementFilterKey = 'nom_departement',
    ): array
    {
            $whereCriteria = $this->applyForbiddenRoles($whereCriteria, self::FORBIDDEN_ROLES);

            $whereCriteria = $this->applyForbiddenEtatsPublication($whereCriteria, self::FORBIDDEN_ETATS);

        if ($allowedDepartement !== null && trim((string)$allowedDepartement) !== '') {
            $whereCriteria = $this->applyAllowedDepartement(
                $whereCriteria,
                $allowedDepartement,
                $departementFilterKey,
            );
        }

        return $whereCriteria;
    }
}