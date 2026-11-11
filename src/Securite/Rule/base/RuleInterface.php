<?php

namespace WebApp\Securite\Rule\base;

use WebApp\Modele\DataObject\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;

/**
 * @template D of DataObjectInterface
 */
interface RuleInterface
{
    function verify(UserInterface $user, DataObjectInterface $target) : ?bool;

}