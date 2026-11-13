<?php

namespace WebApp\Securite\Handler\base;

use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;

/**
 * @template D of DataObjectInterface
 */
interface HandlerInterface
{
    function handle(UserInterface $user, DataObjectInterface $target) : ?bool;
}