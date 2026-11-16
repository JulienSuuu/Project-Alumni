<?php

namespace WebApp\Attributes\routeur;

use Attribute;
use WebApp\Modele\DataObject\enum\Role;

/**
 * Attribut spécifiant qu'une route est limité seulement à un admin système
 */
#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::TARGET_CLASS)]
readonly class AdminOnly extends Is_Granted
{
    public function __construct()
    {
        parent::__construct([Role::AdminSystem]);
    }
}