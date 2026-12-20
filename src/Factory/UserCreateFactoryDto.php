<?php

namespace WebApp\Factory;

use InvalidArgumentException;
use WebApp\Attributes\component\Factory;
use WebApp\Loader\ServiceLoader;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\UserCreation\AlumniCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\DepartmentCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Validator\Hydrator\FormHydrator;

/**
 * Factory chargée d'hydrater le DTO de création d'utilisateur approprié
 * selon le rôle fourni dans les données d'une requête.
 *
 * Sélectionne dynamiquement la classe cible ({@see AlumniCreateDtoForm},
 * {@see DepartmentCreateDtoForm} ou {@see UserCreateDtoForm}) puis délègue
 * l'instanciation à {@see FormHydrator}.
 */
#[Factory]
class UserCreateFactoryDto
{
    /**
     * @param FormHydrator $hydrator Hydrateur injecté automatiquement par {@see ServiceLoader}.
     */
    public function __construct(
        private FormHydrator $hydrator
    ) {}

    /**
     * Valide le rôle dans `$data` et hydrate le DTO de formulaire correspondant.
     *
     * @template T of UserCreateDtoForm
     *
     * @param array<string, mixed> $data Données brutes issues de la requête (doit contenir une clé `'role'`).
     *
     * @return T Instance hydratée du DTO adapté au rôle (ou d'une sous-classe).
     *
     * @throws InvalidArgumentException Si `'role'` est absent ou ne correspond à aucune valeur de {@see Role}.
     */
    public function createFromRequest(array $data): object
    {
        $role = $data['role'] ?? null;
        if ($role === null) {
            throw new InvalidArgumentException("Le rôle de l'utilisateur est obligatoire.");
        }

        $role = Role::tryFrom($role);
        if ($role === null) {
            throw new InvalidArgumentException("Le rôle spécifié est invalide.");
        }

        $dtoclass = match ($role) {
            Role::Alumni => AlumniCreateDtoForm::class,
            Role::Departement => DepartmentCreateDtoForm::class,
            default => UserCreateDtoForm::class,
        };

        return $this->hydrator->hydrate($dtoclass, $data);
    }
}
