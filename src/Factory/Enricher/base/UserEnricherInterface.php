<?php

namespace WebApp\Factory\Enricher\base;

use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;

/**
 * Contrat d'enrichissement spécialisé pour la construction d'un {@see BuilderUtilisateur}
 * à partir d'un formulaire utilisateur ({@see UserFormInterface}).
 *
 * Permet d'appliquer des règles d'hydratation ou de normalisation modulaires
 * avant la finalisation de l'entité utilisateur.
 *
 * @extends EnricherInterface<UserFormInterface, BuilderUtilisateur>
 */
interface UserEnricherInterface extends EnricherInterface
{
    /**
     * Enrichit le builder utilisateur avec les données issues du formulaire.
     *
     * @param UserFormInterface $user Formulaire source fournissant les informations utilisateur.
     * @param BuilderUtilisateur $builder Builder d'entité utilisateur à muter avant construction.
     */
    public function enrich(UserFormInterface $user, BuilderUtilisateur $builder): void;
}
