<?php

namespace WebApp\Factory\UserFactory;

use WebApp\Attributes\component\Factory;
use WebApp\Factory\Enricher\user\BasicUserEnricher;
use WebApp\Factory\UserFactory\base\UserCreateFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderPrea;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\enum\Role;

#[Factory]
class PreaFactory extends AbstractUserFactory implements UserCreateFactoryInterface
{

    public function supports(?Role $role): bool
    {
        return $role === Role::PREA;
    }

    function getEnrichers(): array
    {
        return [
            new BasicUserEnricher()
        ];
    }

    function getBuilder(): BuilderUtilisateur
    {
        return new BuilderPrea();
    }
}