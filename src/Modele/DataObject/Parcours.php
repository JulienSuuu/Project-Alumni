<?php

namespace WebApp\Modele\DataObject;

readonly class Parcours implements Entity
{
    public function __construct(
        public string $nomParcours,
        public string $nomDepartement,
        public string $diplomeParcours,

    ){}
}