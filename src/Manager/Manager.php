<?php

namespace WebApp\Manager;

use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Securite\Handler\base\HandlerInterface;

/**
 * @template T of DataObjectInterface
 * @template H of HandlerInterface
 */
interface Manager
{
    function execute(UserInterface $user, DataObjectInterface $dto) : bool;
}