<?php

namespace WebApp\Modele\DataObject\security\Profil\builder;

use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\Profil\ProfilDepartementDecorateur;
use WebApp\Modele\DataObject\security\Profil\ProfileDto;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;

class ProfilBuilder implements BuilderInterface
{
    private ProfilInterface $profil;

    public function __construct(string $id, Role $role){
        $this->profil = new ProfileDto($role, $id);
    }

    public function withDepartement(array $departement) : ProfilBuilder{
        $this->profil = new ProfilDepartementDecorateur($this->profil, $departement);
        return $this;
    }

    public function build() : ProfilInterface{
        return $this->profil;
    }
}