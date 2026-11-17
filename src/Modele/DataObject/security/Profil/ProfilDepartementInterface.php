<?php

namespace WebApp\Modele\DataObject\security\Profil;

use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;

interface ProfilDepartementInterface extends ProfilInterface, DepartementAwareInterface
{
    function hasDepartement(array|string $departement) : bool;
}