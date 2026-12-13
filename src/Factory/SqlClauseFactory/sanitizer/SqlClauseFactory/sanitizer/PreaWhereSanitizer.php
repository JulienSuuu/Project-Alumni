<?php

declare(strict_types=1);

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\sanitizer;

use WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\traits\ForbiddenRoleTraits;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;



final class PreaWhereSanitizer
{
    use ForbiddenRoleTraits;

    /** @var list<Role> */
    private const array FORBIDDEN_ROLES = [
        Role::AdminSystem,
        Role::PREA,
    ];

    /**
     * @param array<string, array<string, mixed>> $whereCriteria
     * @return array<string, array<string, mixed>>
     */
    public function sanitizeUserListWhere(array $whereCriteria, Utilisateur $user): array
    {
        return $this->applyForbiddenRoles($whereCriteria, self::FORBIDDEN_ROLES);
    }
}