<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Modele\DataObject\entity\utilisateur\AdminPrea;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * @template-implements SqlClauseFactoryInterface<AdminPrea>
 */
#[Factory]
class PreaClauseFactory implements SqlClauseFactoryInterface
{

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
}