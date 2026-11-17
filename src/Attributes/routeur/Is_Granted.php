<?php

namespace WebApp\Attributes\routeur;

use WebApp\Modele\DataObject\enum\Role;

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