<?php

namespace WebApp\Securite\Rule;

use WebApp\Attributes\component\Rule;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Securite\Rule\base\ProfileUpdateRuleInterface;
use WebApp\Securite\Rule\base\ProfileReadInterface;

#[Rule]
class DepartementCheckAlumniRule implements ProfileUpdateRuleInterface, ProfileReadInterface
{

    function verify(UserInterface $user, DataObjectInterface $target): bool
    {
        if($user instanceof DepartementAwareInterface && $target instanceof DepartementAwareInterface){
            return $user->hasRole(Role::Departement) && $target->hasDepartement($user->getNamedDepartements());
        }

        return false;

    }
}