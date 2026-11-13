<?php

namespace WebApp\Securite\Rule;

use WebApp\Attributes\component\Rule;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\base\RoleAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Securite\Rule\base\ProfileUpdateRuleInterface;


#[Rule]
class PreaRule implements ProfileUpdateRuleInterface
{

    /**
     * @param UserInterface $user
     * @param RoleAwareInterface $target
     * @return bool
     */
    function verify(UserInterface $user, DataObjectInterface $target): bool
    {
        return $user->hasRole(Role::PREA) &&  !$target->hasRole(Role::PREA);
    }
}