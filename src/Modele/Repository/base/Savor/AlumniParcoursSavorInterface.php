<?php

namespace WebApp\Modele\Repository\base\Savor;

use WebApp\Modele\DataObject\entity\AlumniParcours;

/**
 * Contrat spécialisé de persistance permettant d'insérer ou de mettre à jour
 * un parcours d'alumni ({@see AlumniParcours}) en une opération.
 */
interface AlumniParcoursSavorInterface
{
    /**
     * Crée le parcours s'il n'existe pas encore ou met à jour l'enregistrement existant.
     *
     * @param AlumniParcours $entity Entité parcours d'alumni à persister.
     *
     * @return bool `true` si l'insertion ou la mise à jour a réussi, `false` sinon.
     */
    public function saveOrUpdate(AlumniParcours $entity): bool;
}
