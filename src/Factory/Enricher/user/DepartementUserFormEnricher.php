<?php

namespace WebApp\Factory\Enricher\user;

use WebApp\Attributes\component\Enricher;
use WebApp\Attributes\Inject;
use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\Form\UserCreation\DepartmentCreateDtoForm;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\DepartementRepository;

#[Enricher]
class DepartementUserFormEnricher implements UserEnricherInterface
{

    public function __construct(#[Inject(DepartementRepository::class)] private DepartementInjectorInterface $injector)
    {
    }

    /**
     * @param object $user
     * @param BuilderUtilisateur $builder
     * @return void
     */
    function enrich(object $user, BuilderInterface $builder): void
    {
        if($user instanceof DepartmentCreateDtoForm && $builder instanceof  BuilderDepartement){
            $builder->setNomDepartement($user->departement)->setDepartementInjector($this->injector);
        }
    }
}