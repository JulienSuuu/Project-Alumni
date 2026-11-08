<?php

namespace WebApp\Securite;

use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Permission;
use WebApp\Modele\DataObject\enum\PolicyAccess;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\PolicyDto;

/**
 * @template T of PolicyDto
 * @template U of UserInterface
 * @template-implements Policy<T, U>
 */
abstract class AbstractPolicy implements Policy
{
    /**
     * @param U $utilisateur
     * @param Permission $permission
     * @param T $subject
     * @return PolicyAccess
     */
    public function can(UserInterface $utilisateur, Permission $permission, PolicyDto $subject): PolicyAccess
    {
       if(!$this->supports($permission, $subject)){
           return PolicyAccess::NONSUPPORTE;
       }

       if($utilisateur->hasRole(Role::AdminSystem)){
           return PolicyAccess::AUTORISE;
       }

       return $this->evaluate($utilisateur, $permission, $subject);
    }

    /**
     * @param U $utilisateur
     * @param Permission $permission
     * @param T $subject
     * @return PolicyAccess
     */
    abstract protected function evaluate(UserInterface $utilisateur, Permission $permission, PolicyDto $subject) : PolicyAccess;
}