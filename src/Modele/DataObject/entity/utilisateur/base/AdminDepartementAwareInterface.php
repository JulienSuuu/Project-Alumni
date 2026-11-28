<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\base;

use WebApp\Modele\DataObject\entity\Departement;

interface AdminDepartementAwareInterface extends DepartementAwareInterface
{
    public function getNomDepartement(): string;

    public function getDepartement(): ?Departement;
}