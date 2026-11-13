<?php

namespace WebApp\Modele\DataObject\security\Profil;

use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\base\RoleAwareInterface;
use WebApp\Modele\DataObject\enum\Role;

interface ProfilInterface extends RoleAwareInterface
{
    function hasId(string $id) : bool;
}