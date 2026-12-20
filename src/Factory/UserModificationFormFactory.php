<?php

namespace WebApp\Factory;

use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationAlumni;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationDepartement;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm;
use WebApp\Validator\Hydrator\FormHydrator;

/**
 * Factory chargée d'hydrater le DTO de modification d'utilisateur approprié
 * selon le {@see Role} cible.
 *
 * Sélectionne dynamiquement la classe cible ({@see ModificationAlumni},
 * {@see ModificationDepartement} ou {@see PersonForm}) puis délègue
 * l'instanciation à {@see FormHydrator}.
 */
class UserModificationFormFactory
{
    /**
     * @param FormHydrator $hydrator Hydrateur utilisé pour instancier et remplir le formulaire.
     */
    public function __construct(
        private FormHydrator $hydrator
    ) {}

    /**
     * Résout la classe de formulaire selon `$role` et hydrate les données de modification.
     *
     * @template T of PersonForm
     *
     * @param array<string, mixed> $data Données brutes issues de la requête de modification.
     * @param Role $role Rôle de l'utilisateur concerné par la modification.
     *
     * @return T Instance hydratée du formulaire correspondant au rôle (ou {@see PersonForm} par défaut).
     */
    public function updateFromRequest(array $data, Role $role): object
    {
        $dataClass = match ($role) {
            Role::Alumni => ModificationAlumni::class,
            Role::Departement => ModificationDepartement::class,
            default => PersonForm::class,
        };
        return $this->hydrator->hydrate($dataClass, $data);
    }
}