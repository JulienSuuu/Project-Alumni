<?php

namespace WebApp\Factory;

use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\Profil\builder\ProfileBuilder;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;

class ProfilFactory
{

    public function createFromUser(object $user) : ProfilInterface{
        $builder=(new ProfileBuilder())->setId($user->getId())->setRole($user->getRole());
        switch ($user->getRole()){
            case Role::Departement;
                $this->withDepartment($user, $builder);
                break;
            case Role::Alumni;

        }
        return (new ProfileBuilder())->build();
    }

    private function withDepartment(DepartementAwareInterface $user, ProfileBuilder $builder) : void{
        $builder->withDepartement($user->getDepartement());
    }

}