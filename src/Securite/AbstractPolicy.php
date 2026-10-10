<?php

namespace WebApp\Securite\Policy;

use WebApp\Modele\DataObject\Permission;
use WebApp\Modele\DataObject\PolicyAccess;
use WebApp\Modele\DataObject\PolicyDto;
use WebApp\Modele\DataObject\Role;
use WebApp\Modele\DataObject\Utilisateur;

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