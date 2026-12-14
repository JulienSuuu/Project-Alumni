<?php

namespace WebApp\Factory;

use InvalidArgumentException;
use WebApp\Attributes\component\Factory;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\UserCreation\AlumniCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\DepartmentCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Validator\Hydrator\FormHydrator;

#[Factory]
class   UserCreateFactoryDto
{
    public function __construct(private FormHydrator $hydrator)
    {}


    /**
     * @template T of UserCreateDtoForm
     * @param array $data
     * @return T
     * @throws InvalidArgumentException
     */
    public function createFromRequest(array $data) : object{
        $role = $data['role'] ?? null;
        if($role === null){throw new InvalidArgumentException("Le rôle de l'utilisateur est obligatoire.");}

        $role = Role::tryFrom($role);
        if($role === null){throw new InvalidArgumentException("Le rôle spécifié est invalide.");}

        $dtoclass = match($role){
            Role::Alumni => AlumniCreateDtoForm::class,
            Role::Departement => DepartmentCreateDtoForm::class,
            default => UserCreateDtoForm::class
        };

        return $this->hydrator->hydrate($dtoclass, $data);
    }
}