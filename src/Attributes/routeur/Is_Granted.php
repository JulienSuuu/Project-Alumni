<?php

namespace WebApp\Attributes\routeur;

use WebApp\Modele\DataObject\enum\Role;

/**
 * Attribut spécifiant qu'une route est limité à un ou plusieurs rôles valide
 * <p>Si l'attribut est spécifié sur une classe, il agit comme une valeur par défault</p>
 */
#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::TARGET_CLASS)]
readonly class Is_Granted
{
    /**
     * @param Role[] $roles
     */
    public function __construct(public array $roles)
    {
    }

}