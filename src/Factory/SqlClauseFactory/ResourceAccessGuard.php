<?php

declare(strict_types=1);

namespace WebApp\Factory\SqlClauseFactory;



use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

final class ResourceAccessGuard
{
    /**
     * @throws ForbiddenException
     */
    public function assertCanAccessUserList(Utilisateur $user): void
    {
        if ($user->getRole() === Role::Alumni) {
            throw new ForbiddenException("Vous n'êtes pas autorisé à accèder à cette ressource");
        }
    }

    /**
     * @throws ForbiddenException
     */
    public function assertCanAccessCandidatures(Utilisateur $user): void
    {
        if ($user->getRole() === Role::Alumni) {
            throw new ForbiddenException("Vous n'êtes pas autorisé à accèder à cette ressource");
        }
    }
}