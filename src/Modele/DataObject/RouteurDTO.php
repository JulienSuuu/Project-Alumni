<?php

namespace WebApp\Modele\DataObject;

class RouteurDTO
{
    /**
     * @param string $path
     * @param array $action
     * @param Role[] $roles
     */
    function __construct(public readonly string $path, public readonly array $action, public readonly array $roles)
    {}
}