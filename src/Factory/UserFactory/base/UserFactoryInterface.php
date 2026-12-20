<?php

namespace WebApp\Factory\UserFactory\base;

use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;

/**
 * Contrat des factories responsables de l'instanciation d'entités {@see Utilisateur}
 * à partir d'un formulaire de création ({@see UserFormInterface}) selon le {@see Role}.
 *
 * Les implémentations concrètes s'appuient généralement sur des enrichisseurs
 * ({@see \WebApp\Factory\Enricher\base\UserEnricherInterface}) et des builders
 * ({@see \WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur})
 * pour assembler l'entité métier correspondant au rôle ciblé.
 */
interface UserFactoryInterface
{
    /**
     * Détermine si cette factory prend en charge la création d'un utilisateur pour le rôle donné.
     *
     * @param Role|null $role Rôle ciblé, ou `null` si aucun rôle n'est spécifié.
     *
     * @return bool `true` si la factory peut traiter ce rôle, `false` sinon.
     */
    public function supports(?Role $role): bool;

    /**
     * Construit et retourne une entité utilisateur à partir des données du formulaire.
     *
     * @param UserFormInterface $createDtoForm DTO de création contenant les informations utilisateur.
     *
     * @return Utilisateur Entité utilisateur hydratée et prête à être persistée.
     */
    public function createFromForm(UserFormInterface $createDtoForm): Utilisateur;
}
