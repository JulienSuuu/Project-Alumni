<?php

namespace WebApp\Services;

use WebApp\Exceptions\DataNotFoundException;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\DepartementRepository;
use WebApp\Modele\Repository\utilisateur\AdminRepository;
use WebApp\Modele\Repository\utilisateur\AlumniRepository;
use WebApp\Modele\Repository\utilisateur\extension\UtilisateurLookupRepository;
use WebApp\Modele\Repository\utilisateur\PreaRepository;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;
use WebApp\Securite\InstanceLoader;

readonly class UtilisateurService
{
    public function __construct(private InstanceLoader $container, private UtilisateurLookupRepository $repository) {}


    /**
     * @throws DataNotFoundException
     * @throws \Exception
     */
    public function getUtilisateurById(string $id): Utilisateur {
        $role = $this->repository->findRole($id);
        if(is_null($role)){
            throw new DataNotFoundException("Vous n'avez pas de rôle associé, veuillez vous reconnecter");
        }
        /**
         * @var ?Utilisateur $user
         */
        $user = $this->getRepositoryByRole($role)?->findByPrimaryKey($id) ?? null;
        if(is_null($user)){
            throw new DataNotFoundException("Vous n'avez pas le bon role");
        }


        return $user;
    }

    public function getRepositoryByRole(Role $role): ?UtilisateurRepository
    {
        $repositoryClass = match ($role) {
            Role::AdminSystem => AdminRepository::class,
            Role::Alumni => AlumniRepository::class,
            Role::Departement => DepartementRepository::class,
            Role::PREA => PreaRepository::class,
            default => null
        };

        if ($repositoryClass === null) {
            return null;
        }

        return $this->container->get($repositoryClass);
    }

    /**
     * @throws DataNotFoundException
     */
    public function updateUtilisateurByID(String $id) : void {
        $user = $this->getUtilisateurById($id);
        $this->getRepositoryByRole($user->getRole())->update($user);
    }
}