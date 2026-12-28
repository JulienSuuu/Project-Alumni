<?php

namespace WebApp\Modele\Repository\base\Injector;

use WebApp\Modele\DataObject\entity\AArchiver;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

/**
 * Contrat d'injection permettant à {@see Utilisateur} de vérifier par chargement différé
 * (lazy loading) si une demande d'archivage ({@see AArchiver}) a été enregistrée.
 */
interface AArchiverInjectorInterface
{
    /**
     * Indique si l'utilisateur a formulé une demande d'archivage.
     *
     * @param string $idUtilisateur Identifiant de l'utilisateur.
     *
     * @return bool `true` si une demande d'archivage existe, `false` sinon.
     */
    public function hasBeenAskedToArchive(string $idUtilisateur): bool;
}
