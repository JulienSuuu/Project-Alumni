<?php

namespace WebApp\Attributes\routeur;

use WebApp\Modele\DataObject\enum\Role;

/**
 * Attribut spécifiant qu'une route est limité seulement aux rôles valides de l'application
 */
#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::TARGET_CLASS)]
readonly class All_Is_Granted extends Is_Granted
{
    public function __construct(){
        parent::__construct([Role::AdminSystem, Role::Alumni, Role::Departement, Role::PREA]);
    }
}