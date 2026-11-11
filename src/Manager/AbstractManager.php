<?php

namespace WebApp\Manager;

use WebApp\Modele\DataObject\DataObjectInterface;
use WebApp\Securite\Handler\base\HandlerInterface;

/**
 * @template T of DataObjectInterface
 * @template H of HandlerInterface
 */

abstract class AbstractManager implements Manager
{
    /**
     @params H[] handlers
     */
    public function __construct(
        private array $handlers ){}


}