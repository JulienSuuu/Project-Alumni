<?php

namespace WebApp\Modele\DataObject;

readonly class Parcours
{
    public function __construct(
        public string $name,
        public string $idDepartement
    ){}
}