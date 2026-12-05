<?php

namespace WebApp\Services\utilisateur\hook;

use WebApp\Attributes\component\Hook;
use WebApp\Attributes\Inject;
use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\UserCreation\AlumniCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\base\Savor\AlumniParcoursSavorInterface;

#[Hook]
class AlumniAfterCreatedHook implements AfterUserCreatedHookInterface
{

    public function __construct(#[Inject(AlumniParcoursRepository::class)]private AlumniParcoursSavorInterface $savor)
    {
    }

    function supports(UserCreateDtoForm $form): bool
    {
        return $form->getRole() === Role::Alumni;
    }

    /**
     * @param Utilisateur $user
     * @param AlumniCreateDtoForm $form
     * @return void
     */
    public function handle(Utilisateur $user, UserCreateDtoForm $form): void
    {
        $alumniParcours = new AlumniParcours(
            $user->id,
            $form->parcours,
            $form->anneeObtention
        );

        $this->savor->saveOrUpdate($alumniParcours);
    }
}