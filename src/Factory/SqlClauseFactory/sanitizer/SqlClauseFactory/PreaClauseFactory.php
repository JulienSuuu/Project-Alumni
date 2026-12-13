<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\sanitizer\PreaWhereSanitizer;
use WebApp\Modele\DataObject\entity\utilisateur\AdminPrea;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * @template-implements AbstractSqlClauseFactory<AdminPrea>
 */
#[Factory]
class PreaClauseFactory extends AbstractSqlClauseFactory
{
    public function __construct(
        private PreaWhereSanitizer $sanitizer = new PreaWhereSanitizer(),
    )
    {
    }


    public function supports(?Role $role): bool
    {
        return $role === Role::PREA;
    }

    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        return [];
    }

    public function getUserListClauseForUser(Utilisateur $user): array
    {
        return [
            'not_equals'=> [
                'role' => [Role::AdminSystem->value, Role::PREA->value]
            ]
        ];
    }

    /**
     * @param array<string, array<string, mixed>> $whereCriteria
     * @return array<string, array<string, mixed>>
     */
    public function sanitizeUserListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $this->sanitizer->sanitizeUserListWhere($whereCriteria, $user);
    }

    public function sanitizeEventListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return [];
    }

    public function getEventListClauseForUser(Utilisateur $user): array
    {
        return [];
    }
}