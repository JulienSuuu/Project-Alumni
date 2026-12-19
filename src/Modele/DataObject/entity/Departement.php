<?php

namespace WebApp\Modele\DataObject\entity;

use WebApp\Modele\DataObject\entity\base\Entity;

readonly class Departement implements Entity
{
    public function __construct(public string $nomDepartement, public string $description)
    {}

    function getId(): string|int
    {
        return $this->nomDepartement;
    }
}