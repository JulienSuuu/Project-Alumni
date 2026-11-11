<?php

namespace WebApp\Securite\Rule\base;

use WebApp\Modele\DataObject\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Securite\Handler\base\ProfilUpdateInterface;

class SelfUpdate implements ProfileUpdateRuleInterface
{

    function verify(UserInterface $user, DataObjectInterface $target): ?bool
    {
        return $target->hasId($user->getId());
    }
}