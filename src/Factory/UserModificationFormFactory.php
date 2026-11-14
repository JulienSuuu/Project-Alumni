<?php

namespace WebApp\Factory;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationAlumni;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationDepartement;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationUtilisateurForm;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm;
use WebApp\Validator\Hydrator\FormHydrator;

class UserModificationFormFactory
{
    public function __construct(private FormHydrator $hydrator)
    {}

    /**
     * @template T of PersonForm
     * @param array $data
     * @param Role $role
     * @return T
     */
    public function updateFromRequest(array $data, Role $role) : object {
        $dataClass = match ($role) {
            ROLE::Alumni => ModificationAlumni::class,
            Role::Departement => ModificationDepartement::class,
            default => ModificationUtilisateurForm::class
        };
        return $this->hydrator->hydrate($dataClass, $data);
    }
}