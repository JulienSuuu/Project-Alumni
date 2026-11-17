<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\base;

use WebApp\Modele\DataObject\entity\Departement;

interface DepartementAwareInterface
{
    /***
     * @return String[]
     */
    function getNamedDepartements() : array;
    function hasDepartement(string|array $departement) : bool;

}