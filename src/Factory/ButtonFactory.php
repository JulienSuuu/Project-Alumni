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
    function createReturnButtonForUserList(?Role $role) : ButtonReturn
    {
        return match ($role) {
            Role::AdminSystem, Role::PREA, Role::Departement => new ButtonReturn("hub", 'utilisateurs', title: "Retour à la liste"),
            default => throw new ForbiddenException("Vous n'avez pas les droits d'accès")
        };
    }
}