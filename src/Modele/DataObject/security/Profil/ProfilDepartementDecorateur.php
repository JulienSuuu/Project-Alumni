<?php

namespace WebApp\Modele\DataObject\security\Profil;

use WebApp\Modele\DataObject\enum\Role;

readonly class ProfilDepartementDecorateur implements ProfilDepartementInterface
{

    public function __construct(
        private ProfilInterface $profil,
        private array $departements=[]
    ){}

    public function hasDepartement(array|string $departement): bool
    {
        if(is_string($departement)){
            return in_array($departement, $this->departements);
        }

        return array_any($departement, fn(string $d) => in_array($d, $this->departements, true));
    }

    public function hasId(string $id) : bool{
        return $this->profil->hasId($id);
    }

    public function hasRole(Role $role) : bool{
        return $this->profil->hasRole($role);
    }

    public function getRole(): Role
    {
        return $this->profil->getRole();
    }

    function getNamedDepartements(): array
    {
        return $this->departements;
    }
}