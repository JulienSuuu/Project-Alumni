<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;

/**
 * Injector permettant à la classe {@link Alumni} de récupérer ses parcours par lazy loading
 */
interface AlumniParcoursInjectorInterface
{
    /**
     * <p>Récupère tous les parcours de l'alumni</p>
     * @param string $idAlumni
     * @return AlumniParcours[]
     */
    function findForAlumni(string $idAlumni) : array;
}