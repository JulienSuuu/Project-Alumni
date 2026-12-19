<?php

namespace WebApp\Factory\UserFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Attributes\Inject;
use WebApp\Factory\Enricher\user\BasicUserEnricher;
use WebApp\Factory\Enricher\user\DepartementUserFormEnricher;
use WebApp\Factory\UserFactory\base\UserCreateFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderDepartement;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\cache\DepartementCachedRepository;

#[Factory]
class DepartementFactory extends AbstractUserFactory implements UserCreateFactoryInterface
{

    public function __construct(#[Inject(DepartementCachedRepository::class)] private DepartementInjectorInterface $injector)
    {
    }

    public function supports(?Role $role): bool
    {
        return $role === Role::Departement;
    }

    function getEnrichers(): array
    {
        return [
            new BasicUserEnricher(),
            new DepartementUserFormEnricher($this->injector)
        ];
    }

    function getBuilder(): BuilderUtilisateur
    {
        return new BuilderDepartement();
    }
}