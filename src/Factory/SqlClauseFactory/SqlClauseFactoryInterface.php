<?php

namespace WebApp\Factory\SqlClauseFactory;

use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;

/**
 * @template U of Utilisateur
 */
interface SqlClauseFactoryInterface
{
    public function supports(?Role $role): bool;

    /**
     * @param Utilisateur $user
     * @return array
     * @throws ForbiddenException
     */
    public function getCandidatureClauseForUser(Utilisateur $user) : array;

    /**
     * @param Utilisateur $user
     * @return array
     * @throws ForbiddenException
     */
    public function getUserListClauseForUser(Utilisateur $user): array;

    public function sanitizeUserListWhere(array $whereCriteria, Utilisateur $user): array;

    public function sanitizeEventListWhere(array $whereCriteria, Utilisateur $user): array;

    public function getEventListClauseForUser(Utilisateur $user): array;
}