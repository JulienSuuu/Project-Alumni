<?php

namespace WebApp\Modele\DataObject\security\Profil;

use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\PolicyDto;

readonly class ProfilDepartementDecorateur implements ProfilDepartementInterface
{

    public function __construct(
        private ProfilInterface $profil,
        private array $departements=[]
    ){}

    public function hasDepartement(array $departement): bool
    {
        return array_any($departement, fn(string $d) => in_array($d, $this->departements, true));
    }

    public function hasId(string $id) : bool{
        return $this->profil->hasId($id);
    }

    public function hasRole(Role $role) : bool{
        return $this->profil->hasRole($role);
    }
}