<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\AlumniParcours;

interface AlumniParcoursInjectorInterface
{
    /**
     * @param string $idAlumni
     * @return AlumniParcours[]
     */
    function findForAlumni(string $idAlumni) : array;
}