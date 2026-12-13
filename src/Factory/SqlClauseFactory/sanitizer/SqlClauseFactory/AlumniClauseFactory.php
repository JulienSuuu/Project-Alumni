<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\sanitizer\AlumniWhereSanitizer;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * @template-implements AbstractSqlClauseFactory<Alumni>
 */
#[Factory]
class AlumniClauseFactory extends AbstractSqlClauseFactory
{


    public function __construct(private AlumniWhereSanitizer $sanitizer)
    {
    }

    public function supports(?Role $role): bool
    {
        return $role === Role::Alumni;
    }


    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        return [];
    }


    public function getUserListClauseForUser(Utilisateur $user): array
    {
        return [];
    }

    public function sanitizeEventListWhere(array $whereCriteria, Utilisateur $user): array
    {
        $departements = $user->getNamedDepartements();
        $allowedDepartement = $departements[0] ?? null;
        return $this->sanitizer->sanitize(
            whereCriteria: $whereCriteria,
            allowedDepartement: $allowedDepartement,
        );
    }

    public function getEventListClauseForUser(Utilisateur $user): array
    {
        return [
        'any' => [
            'departements_liste' => $user->getNamedDepartements(),
        ],
    ];
    }
}