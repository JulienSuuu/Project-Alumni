<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;

#[Factory]
class FallBackFactory
{
    /**
     * @throws ForbiddenException
     */
    function createFallBackForUserList(Role $role) : ReturnTarget
    {
        return match ($role) {
            Role::AdminSystem, Role::Departement, Role::PREA => new ReturnTarget("hub", "utilisateurs"),
            default => throw new ForbiddenException("Vouus n'avez pas les droit d'accès à la liste des utilisateurs")
        };
    }

    /**
     * @throws ForbiddenException
     */
    function createFallBackForEventList(Role $role) : ReturnTarget
    {
        return match ($role) {
            Role::AdminSystem, Role::Departement, Role::PREA, Role::Alumni => new ReturnTarget("hub", "evenements"),
            default => throw new ForbiddenException("Vouus n'avez pas les droit d'accès à la liste des utilisateurs")
        };
    }
}