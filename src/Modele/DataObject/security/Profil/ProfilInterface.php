<?php

namespace WebApp\Modele\DataObject\security\Profil;

use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\enum\Role;

interface ProfilInterface extends DataObjectInterface
{
    function hasId(String $id) : bool;
    function hasRole(Role $role) : bool;
}