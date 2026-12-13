<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Modele\DataObject\entity\utilisateur\AdminSysteme;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * @template-implements AbstractSqlClauseFactory<AdminSysteme>
 */
#[Factory]
class AdminClauseFactory extends AbstractSqlClauseFactory
{

    public function supports(?Role $role): bool
    {
        return $role === Role::AdminSystem;
    }

    /**
     * @param AdminSysteme $user
     * @return array
     */
    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        return [];
    }


    /**
     * @param AdminSysteme $user
     * @return array
     */
    public function getUserListClauseForUser(Utilisateur $user): array
    {
        return [];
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