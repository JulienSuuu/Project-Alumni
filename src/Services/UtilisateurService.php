<?php

namespace WebApp\Services;

use Exception;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Factory\UserRepositoryFactory;
use WebApp\Loader\ServiceLoader;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\DepartementRepository;
use WebApp\Modele\Repository\utilisateur\AdminRepository;
use WebApp\Modele\Repository\utilisateur\AlumniRepository;
use WebApp\Modele\Repository\utilisateur\extension\UtilisateurLookupRepository;
use WebApp\Modele\Repository\utilisateur\PreaRepository;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;

readonly class UtilisateurService
{
    public function __construct(
        private UtilisateurLookupRepository $repository,
        private UserRepositoryFactory $factory
    ) {}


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

    /**
     * @throws DataNotFoundException
     */
    public function getRepositoryByRole(Role $role): UtilisateurRepository
    {
        return $this->factory->getRepositoryByRole($role);
    }

    /**
     * @throws DataNotFoundException
     */
    public function updateUtilisateur(Utilisateur $user) : void {
        $this->getRepositoryByRole($user->getRole())?->update($user);
        if($user->getRole()==Role::Alumni && $user->getNonce()!=null){
            MailerService::sendVerificationEmail($user);
        }
    }

    public function verifierEmail(string $nonce): void {
        if(empty($nonce)) throw new Exception();
        $repo = $this->factory->getRepositoryByRole(Role::Alumni);
        $objet = $repo->findByNonce($nonce);
        if($objet == null) throw new Exception();
        $objet->setEstVerifie(true);
        $objet->setNonce(null);
        $repo->update($objet);
    }


}