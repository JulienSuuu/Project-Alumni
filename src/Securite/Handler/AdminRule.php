<?php

namespace WebApp\Securite\Handler;

use WebApp\Attributes\component\Rule;
use WebApp\Modele\DataObject\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Securite\Handler\base\ProfileHandlerInterface;
use WebApp\Securite\Rule\base\ProfileUpdateRuleInterface;

#[Rule(priority: 6)]
class AdminRule implements ProfileUpdateRuleInterface
{
    function verify(UserInterface $user, DataObjectInterface $target): ?bool
    {
        return $user->hasRole($user->getRole());
    }
}