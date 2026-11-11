<?php

namespace WebApp\Modele\DataObject\security\Profil;

use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\PolicyDto;

class ProfileDto implements PolicyDto
{
    private Role $role;
    private String $id;

    /**
     * @param array $departements = null;
     * @param String $id
     */
    public function __construct(array $departements, string $id)
    {
        $this->departements = $departements;
        $this->id = $id;
    }

    public function hasDepartement(string $departement): bool{
        return in_array($departement,$this->departements);
    }

    public function hasId(string $id): bool{
        return $id==$this->id;
    }

    /**
     * @param DepartementAwareInterface $user
     */

    static function createFromUser(UserInterface $user): ProfileDto {
        return new self($user->getDepartement(), $user->getId());
    }




}