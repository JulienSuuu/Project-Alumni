<?php

namespace WebApp\Securite;

use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Permission;
use WebApp\Modele\DataObject\enum\PolicyAccess;
use WebApp\Modele\DataObject\security\PolicyDto;


/**
 * @template T of PolicyDto
 * @template U of UserInterface
 */
interface Policy
{
    /**
     * @param U $utilisateur
     * @param Permission $permission
     * @param T $subject
     * @return PolicyAccess
     */
    function can(UserInterface $utilisateur, Permission $permission, PolicyDto $subject) : PolicyAccess;

    /**
     * @param Permission $permission
     * @param T $subject
     * @return bool
     */
    function supports(Permission $permission, PolicyDto $subject) : bool;
}