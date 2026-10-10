<?php

namespace WebApp\Securite\Policy;

use WebApp\Modele\DataObject\Permission;
use WebApp\Modele\DataObject\PolicyAccess;
use WebApp\Modele\DataObject\PolicyDto;
use WebApp\Modele\DataObject\Utilisateur;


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