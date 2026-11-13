<?php

namespace WebApp\Securite\Rule;

use WebApp\Attributes\component\Rule;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Securite\Rule\base\ProfileUpdateRuleInterface;

#[Rule(priority: 98)]
class SelfRule implements ProfileUpdateRuleInterface
{

    function verify(UserInterface $user, DataObjectInterface $target): bool
    {
        return $target->hasId($user->getId());
    }
}