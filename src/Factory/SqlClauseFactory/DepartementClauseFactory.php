<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Factory\SqlClauseFactory\sanitizer\DepartementWhereSanitizer;
use WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * @template-implements AbstractSqlClauseFactory<AdminDepartement>
 */
#[Factory]
class DepartementClauseFactory extends AbstractSqlClauseFactory
{
    public function __construct(private DepartementWhereSanitizer $sanitizer)
    {
    }

    public function supports(?Role $role): bool
    {
        return $role === Role::Departement;
    }

    /**
     * @param AdminDepartement $user
     * @return array<string, mixed>
     */
    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        return ['nomdepartement' => $user->getNamedDepartements()[0]];
    }

    /**
     * @param AdminDepartement $user
     * @return array<string, mixed>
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
     * @param array<string, array<string, mixed>> $whereCriteria
     * @param AdminDepartement $user
     * @return array<string, array<string, mixed>>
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
     * @param array<string, array<string, mixed>> $whereCriteria
     * @param AdminDepartement $user
     * @return array<string, array<string, mixed>>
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
     * @param AdminDepartement $user
     * @return array[]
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