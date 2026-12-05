<?php

namespace WebApp\Securite\Rule;

use WebApp\Attributes\component\Rule;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\Profil\ProfilDepartementInterface;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;
use WebApp\Securite\Rule\base\ProfileReadInterface;

#[Rule]
class AlumniWantToSeeProfile implements ProfileReadInterface
{
    /**
     * @param UserInterface $user
     * @param ProfilInterface $target
     * @return bool
     */
    function verify(UserInterface $user, DataObjectInterface $target): bool
    {
        if(!$user->hasRole(Role::Alumni)) return false;

        if($user instanceof DepartementAwareInterface) {
            return match($target->getRole()) {
                Role::Departement => $target->hasDepartement($user->getNamedDepartements()),
                Role::PREA => true,
                default => false,
            };
        }

        return false;
    }
}