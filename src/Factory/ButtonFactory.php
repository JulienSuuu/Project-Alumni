<?php

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\ButtonReturn;

#[Factory]
class ButtonFactory
{
    /**
     * @throws ForbiddenException
     */
    function createReturnButtonForUserList(?Role $role, array $params) : ButtonReturn
    {
        return match ($role) {
            Role::AdminSystem, Role::PREA, Role::Departement => new ButtonReturn("hub", 'utilisateurs', title: "Retour à la liste", params: $params),
            default => throw new ForbiddenException("Vous n'avez pas les droits d'accès")
        };
    }

    function createReturnButtonForEventList(?Role $role, array $params) : ButtonReturn
    {
        return match ($role) {
            Role::AdminSystem, Role::PREA, Role::Departement, Role::Alumni => new ButtonReturn("hub", 'evenements', title: "Retour à la liste", params: $params),
            default => throw new ForbiddenException("Vous n'avez pas les droits d'accès")
        };
    }
}