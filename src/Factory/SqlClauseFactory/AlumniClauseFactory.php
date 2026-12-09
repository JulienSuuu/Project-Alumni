<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * @template-implements AbstractSqlClauseFactory<Alumni>
 */
#[Factory]
class AlumniClauseFactory extends AbstractSqlClauseFactory
{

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
}