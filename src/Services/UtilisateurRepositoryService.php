<?php

namespace WebApp\Services;

use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\AdminRepository;
use WebApp\Modele\Repository\utilisateur\AlumniRepository;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;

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