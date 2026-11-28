<?php

namespace WebApp\Modele\DataObject\security\Profil;

use WebApp\Modele\DataObject\enum\Role;

class ProfileDto implements ProfilInterface
{
    private Role $role;
    private String $id;

    /**
     * @param Role $role
     * @param String $id
     */
    public function __construct(Role $role, string $id)
    {
        $this->role = $role;
        $this->id = $id;
    }


    public function hasId(string $id): bool{
        return $id===$this->id;
    }

    function hasRole(Role $role): bool
    {
        return $this->role===$role;
    }

    function getRole(): Role
    {
        return $this->role;
    }
}