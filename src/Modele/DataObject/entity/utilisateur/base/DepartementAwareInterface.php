<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\base;

use WebApp\Modele\DataObject\entity\Departement;

interface DepartementAwareInterface extends UserInterface
{
    /***
     * @return Departement[]
     */
    function getDepartement() : array|Departement;
    function hasDepartement(string $departement) : bool;
}