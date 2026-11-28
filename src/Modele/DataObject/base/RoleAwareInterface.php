<?php

namespace WebApp\Modele\DataObject\base;

use WebApp\Modele\DataObject\enum\Role;

interface RoleAwareInterface extends DataObjectInterface
{
    function hasRole(Role $role) : bool;
    function getRole() : Role;
}