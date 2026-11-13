<?php

namespace WebApp\Manager;

use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Securite\Handler\base\HandlerInterface;

/**
 * @template T of DataObjectInterface
 * @template H of HandlerInterface
 */

abstract class AbstractManager implements Manager
{
    /**
     @params H[] rules
     */
    public function __construct(
        private array $rules ){}

    public function execute(UserInterface $user, DataObjectInterface $dto): bool
    {
        foreach ($this->rules as $rule){
            $bool=$rule->verify($user, $dto);
            if($bool){return $bool;}
        }
        return false;
    }

    /**
     * @return H[]
     */
    public function getRules(): array {
        return $this->rules;
    }

    public function executeHandler(UserInterface $user, DataObjectInterface $dto){}
}