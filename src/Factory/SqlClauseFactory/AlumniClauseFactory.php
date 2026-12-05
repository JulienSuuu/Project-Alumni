<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * @template-implements SqlClauseFactoryInterface<Alumni>
 */
#[Factory]
class AlumniClauseFactory implements SqlClauseFactoryInterface
{

    public function supports(?Role $role): bool
    {
        return $role === Role::Alumni;
    }

    /**
     * @throws ForbiddenException
     */
    public function getCandidatureClauseForUser(Utilisateur $user): array
    {
        throw new ForbiddenException("Vous n'êtes pas autorisé à accèder à cette ressource");
    }

    /**
     * @throws ForbiddenException
     */
    public function getUserListClauseForUser(Utilisateur $user): array
    {
        throw new ForbiddenException("Vous n'êtes pas autorisé à cette ressource");
    }
}