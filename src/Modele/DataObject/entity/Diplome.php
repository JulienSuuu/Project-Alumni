<?php

namespace WebApp\Modele\DataObject\entity;

use WebApp\Modele\DataObject\entity\base\Entity;

readonly class Diplome implements Entity
{
   function __construct(public string $type, public string $description)
   {

   }

    function getId(): string|int
    {
        return $this->type;
    }
}