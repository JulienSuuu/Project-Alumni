<?php

namespace WebApp\Modele\DataObject;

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