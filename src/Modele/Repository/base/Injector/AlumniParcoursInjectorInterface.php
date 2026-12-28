<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;

/**
 * Contrat d'injection permettant à {@see Alumni} de charger ses parcours
 * ({@see AlumniParcours}) par chargement différé (lazy loading).
 */
interface AlumniParcoursInjectorInterface
{
    /**
     * Récupère tous les parcours associés à un alumni donné.
     *
     * @param string $idAlumni Identifiant de l'alumni.
     *
     * @return list<AlumniParcours>
     */
    public function findForAlumni(string $idAlumni): array;
}
