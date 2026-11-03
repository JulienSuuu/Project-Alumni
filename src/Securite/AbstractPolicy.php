<?php

namespace WebApp\Securite;

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Permission;
use WebApp\Modele\DataObject\enum\PolicyAccess;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\PolicyDto;

/**
 * @template T of PolicyDto
 * @template-implements Policy<T>
 */
abstract class AbstractPolicy implements Policy
{
    /**
     * @param Utilisateur $utilisateur
     * @param Permission $permission
     * @param T $subject
     * @return PolicyAccess
     */
    public function can(Utilisateur $utilisateur, Permission $permission, PolicyDto $subject): PolicyAccess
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
     * @param Utilisateur $utilisateur
     * @param Permission $permission
     * @param T $subject
     * @return PolicyAccess
     */
    abstract protected function evaluate(Utilisateur $utilisateur, Permission $permission, PolicyDto $subject) : PolicyAccess;
}