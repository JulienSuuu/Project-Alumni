<?php

namespace WebApp\Securite\Rule\base;

use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;

class SelfUpdate implements ProfileUpdateRuleInterface
{

    function verify(UserInterface $user, DataObjectInterface $target): ?bool
    {
        return $target->hasId($user->getId());
    }
}