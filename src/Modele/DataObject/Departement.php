<?php

namespace WebApp\Modele\DataObject;

readonly class Departement implements Entity
{
    public function __construct(public string $nomDepartement, public string $description)
    {}
}