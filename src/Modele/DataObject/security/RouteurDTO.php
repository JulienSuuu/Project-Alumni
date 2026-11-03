<?php

namespace WebApp\Modele\DataObject\security;

use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;

readonly class RouteurDTO
{
    /**
     * @param string $path
     * @param array $action
     * @param Role[] $roles
     * @param EtatUtilisateur[] $etats
     */
    function __construct(public string $path, public array $action, public array $roles, public array $etats)
    {}
}