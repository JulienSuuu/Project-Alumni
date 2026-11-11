<?php

namespace WebApp\Modele\DataObject\security\Profil\builder;

use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\Profil\ProfileDto;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;

class ProfileBuilder
{
    private ProfilInterface $profil;
    private Role $role;
    private string $id;

    public function setId(string $id) : ProfileBuilder{
        $this->id = $id;
        return $this;
    }

    public function setRole(Role $role) : ProfileBuilder{
        $this->role = $role;
        return this;
    }

    public function withDepartement(array $departement) : ProfileBuilder{
        $this->profil = new ProfileDto($departement, $this->id);
        return $this;
    }

    public function build() : ProfilInterface{
        if(is_null($this->profil)){
            return new ProfileDto($this->id, $this->role);
        }
        return $this->profil;
    }



}