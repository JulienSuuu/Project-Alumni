<?php

namespace WebApp\Factory\Enricher\user;

use WebApp\Attributes\component\Enricher;
use WebApp\Attributes\Inject;
use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\Form\UserCreation\AlumniCreateDtoForm;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;

#[Enricher]
class AlumniFormEnricher implements UserEnricherInterface
{

    public function __construct(#[Inject(AlumniParcoursRepository::class)] private AlumniParcoursInjectorInterface $injector)
    {
    }

    /**
     * @param object $user
     * @param BuilderUtilisateur $builder
     * @return void
     */
    function enrich(object $user, BuilderInterface $builder): void
    {
        if($user instanceof AlumniCreateDtoForm && $builder instanceof BuilderAlumni){
            $builder
                ->setDateNaissance($user->dateNaissance)
                ->setNumEtudiant($user->numEtudiant)
                ->setAlumniParcoursInjector($this->injector);
        }
    }
}