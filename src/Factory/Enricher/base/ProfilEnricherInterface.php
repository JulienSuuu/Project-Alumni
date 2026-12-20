<?php

namespace WebApp\Factory\Enricher\base;

use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\security\Profil\builder\ProfilBuilder;

/**
 * Contrat d'enrichissement spécialisé pour la construction d'un {@see ProfilBuilder}
 * à partir d'un {@see UserInterface}.
 *
 * Les implémentations sont typiquement injectées via `#[InjectArray]` dans
 * {@see \WebApp\Factory\ProfilFactory} afin d'ajouter des droits ou
 * métadonnées de sécurité au profil en cours de construction.
 *
 * @extends EnricherInterface<UserInterface, ProfilBuilder>
 */
interface ProfilEnricherInterface extends EnricherInterface
{
    /**
     * Enrichit le builder de profil avec les informations issues de l'utilisateur.
     *
     * @param UserInterface $user Utilisateur source fournissant les attributs de sécurité.
     * @param ProfilBuilder $builder Builder de profil à muter avant l'appel à `build()`.
     */
    public function enrich(UserInterface $user, ProfilBuilder $builder): void;
}
