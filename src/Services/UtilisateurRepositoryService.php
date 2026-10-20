<?php

namespace WebApp\Services;

use WebApp\Modele\DataObject\Role;
use WebApp\Modele\Repository\AdminRepository;
use WebApp\Modele\Repository\AlumniRepository;
use WebApp\Modele\Repository\UtilisateurRepository;

class UtilisateurRepositoryService
{
    static function getRepositoryByRole(Role $role) : ?UtilisateurRepository
    {
        return match ($role) {
            Role::AdminSystem => new AdminRepository(),
            Role::Alumni => new AlumniRepository(),
            default => null
        };
    }



}