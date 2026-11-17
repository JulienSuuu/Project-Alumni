<?php

namespace WebApp\Securite\Rule;

use WebApp\Attributes\component\Rule;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Securite\Rule\base\ProfileUpdateRuleInterface;

#[Rule]
class DepartementCheckAlumniRule implements ProfileUpdateRuleInterface
{

    function verify(UserInterface $user, DataObjectInterface $target): bool
    {
        if($user instanceof DepartementAwareInterface && $target instanceof DepartementAwareInterface){
            return $target->hasDepartement($user->getNamedDepartements());
        }

        return false;

    }
}