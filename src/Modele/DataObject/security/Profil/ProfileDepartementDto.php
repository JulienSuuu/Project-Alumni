<?php

namespace WebApp\Modele\DataObject\security\Profil;

use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\PolicyDto;

class ProfileDepartementDto implements ProfilDepartementInterface
{
    private string $id;
    private Role $role;
    private array $departements=[];

    public function hasDepartement(string $departement) : bool{
        return in_array($departement, $this->departements);
    }

    public function hasId(string $id) : bool{
        return $id == $this->id;
    }

    public function hasRole(string $role) : bool{
        return $role == $this->role;
    }
}