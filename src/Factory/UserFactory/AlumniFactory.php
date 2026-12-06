<?php

namespace WebApp\Factory\UserFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Attributes\Inject;
use WebApp\Factory\Enricher\user\AlumniFormEnricher;
use WebApp\Factory\Enricher\user\BasicUserEnricher;
use WebApp\Factory\UserFactory\base\UserCreateFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;

#[Factory]
class AlumniFactory extends AbstractUserFactory implements UserCreateFactoryInterface
{
    public function __construct(
        #[Inject(AlumniParcoursRepository::class)]private AlumniParcoursInjectorInterface $injector
    ){}

    public function supports(?Role $role): bool
    {
        return $role === Role::Alumni;
    }

    function getEnrichers(): array
    {
        return [
            new BasicUserEnricher(),
            new AlumniFormEnricher($this->injector)
        ];
    }

    function getBuilder(): BuilderUtilisateur
    {
        return new BuilderAlumni();
    }
}