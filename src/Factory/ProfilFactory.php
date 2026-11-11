<?php

namespace WebApp\Factory;

use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\Profil\builder\ProfilBuilder;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;

class ProfilFactory
{
    public function createFromUser(UserInterface $user) : ProfilInterface
    {
        $builder = new ProfilBuilder($user->getId(), $user->getRole());

        match ($user->getRole()) {
            Role::Alumni, Role::Departement => $this->withDepartment($user, $builder),
            default => null,
        };

        return $builder->build();
    }

    private function withDepartment(UserInterface $user, ProfilBuilder $builder): void
    {
        if ($user instanceof DepartementAwareInterface) {
            $builder->withDepartement($user->getNamedDepartements());
        }
    }
}