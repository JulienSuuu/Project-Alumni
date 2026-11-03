<?php

namespace WebApp\Securite;

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Permission;
use WebApp\Modele\DataObject\enum\PolicyAccess;
use WebApp\Modele\DataObject\security\PolicyDto;


/**
 * @template T of PolicyDto
 */
interface Policy
{
    /**
     * @param Utilisateur $utilisateur
     * @param Permission $permission
     * @param T $subject
     * @return PolicyAccess
     */
    function can(Utilisateur $utilisateur, Permission $permission, PolicyDto $subject) : PolicyAccess;

    /**
     * @param Permission $permission
     * @param T $subject
     * @return bool
     */
    function supports(Permission $permission, PolicyDto $subject) : bool;
}