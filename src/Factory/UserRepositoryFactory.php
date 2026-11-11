<?php

namespace WebApp\Factory;

use WebApp\Attributes\InjectArray;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;

class UserRepositoryFactory
{
    /**
     * @param array<UtilisateurRepository> $repository
     */
    public function __construct(
        #[InjectArray(UtilisateurRepository::class)] private array $repository
    )
    {}

    /**
     * @throws DataNotFoundException
     */
    public function getRepositoryByRole(Role $role) : UtilisateurRepository {
        foreach ($this->repository as $repo){
            if($repo->supports($role)){
                return $repo;
            }
        }

        throw new DataNotFoundException("Votre rôle est inconnu");
    }

}