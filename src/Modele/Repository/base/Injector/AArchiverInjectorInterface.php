<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\AArchiver;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

/**
 * Injector permettant à la classe {@link Utilisateur} de récupérer s'il a demandé à être archiver par lazy loading
 */
interface AArchiverInjectorInterface
{
    /**
     * <p>Récupère tous les parcours de l'alumni</p>
     * @param string $idAlumni
     * @return bool
     */
    function hasBeenAskedToArchive(string $idUtilisateur) : bool;
}