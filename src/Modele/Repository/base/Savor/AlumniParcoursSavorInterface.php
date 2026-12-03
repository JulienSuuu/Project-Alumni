<?php

namespace WebApp\Modele\Repository\base\Savor;

use WebApp\Modele\DataObject\entity\AlumniParcours;

interface AlumniParcoursSavorInterface
{
    function saveOrUpdate(AlumniParcours $entity): bool;
}