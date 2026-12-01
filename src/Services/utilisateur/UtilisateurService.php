<?php

namespace WebApp\Services\utilisateur;

use Exception;
use WebApp\Attributes\Inject;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ValidationException;
use WebApp\Factory\UserEntityFactory;
use WebApp\Factory\UserRepositoryFactory;
use WebApp\Lib\MotDePasse;
use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\UserCreation\AlumniCreateDtoForm;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\utilisateur\extension\UtilisateurLookupRepository;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;
use WebApp\Services\base\MailerServiceInterface;
use WebApp\Services\MailerService;
use WebApp\Validator\FormValidator;

readonly class UtilisateurService
{
    public function __construct(
        private UtilisateurLookupRepository $repository,
        private UserRepositoryFactory $repositoryFactory,
        private AlumniParcoursRepository $alumniParcoursRepository,
        private UserEntityFactory $entityFactory,
        private FormValidator $validator,
        #[Inject(MailerService::class)] private MailerServiceInterface $mailer
    ) {}


    /**
     * @throws DataNotFoundException
     * @throws \Exception
     */
    public function getUtilisateurById(string $id): Utilisateur {
        $role = $this->repository->findRole($id);
        if(is_null($role)){
            throw new DataNotFoundException("Le rôle est introuvable pour cette utilisateur");
        }
        /**
         * @var ?Utilisateur $user
         */
        $user = $this->getRepositoryByRole($role)?->findByPrimaryKey($id) ?? null;
        if(is_null($user)){
            throw new DataNotFoundException("Le rôle est incorrecte");
        }


        return $user;
    }

    /**
     * @throws DataNotFoundException
     */
    public function getRepositoryByRole(Role $role): UtilisateurRepository
    {
        return $this->repositoryFactory->getRepositoryByRole($role);
    }

    /**
     * @throws DataNotFoundException
     */
    public function updateUtilisateur(Utilisateur $user) : void {
        $this->getRepositoryByRole($user->getRole())?->update($user);
    }

    /**
     * @param UserCreateDtoForm $form
     * @return void
     * @throws ValidationException
     * @throws DataNotFoundException
     */
    public function createAndSave(UserCreateDtoForm $form) : void {
        $this->validator->validateWithException($form);

        $role = $form->getRole();
        $motDePasseClair = MotDePasse::genererMDPaleatoire();

        $user = $this->entityFactory->createFromRequest($form);
        $user->setMotDePasse(MotDePasse::genereMDP($motDePasseClair));

        $repository = $this->getRepositoryByRole($role);
        $repository->save($user);
        if($form instanceof AlumniCreateDtoForm){
            $alumniParcours = new AlumniParcours(
                $user->id,
                $form->parcours,
                $form->anneeObtention
            );

            $this->alumniParcoursRepository->saveOrUpdate($alumniParcours);
        }
        MailerService::verifierEmailUtilisateur($user);

        $this->sendCreateMail($user, $motDePasseClair);
    }

    public function sendCreateMail(Utilisateur $utilisateur, string $motDePasseClair) : void {$this->mailer->sendCreateMail($utilisateur, $motDePasseClair);}
    public function sendDeleteMail(Utilisateur $utilisateur) : void {$this->mailer->sendDeleteMail($utilisateur);}

    /**
     * @throws DataNotFoundException
     */
    public function deleteUtilisateur(string $id) : void {
        $user = $this->getUtilisateurById($id);
        $repository = $this->getRepositoryByRole($user->getRole());

        $repository->delete($user);

        $this->sendDeleteMail($user);
    }

    public function verifierMail(string $nonce) : Entity {
        if(empty($nonce)) throw new Exception();
        $id = $this->repository->findIdByNonce($nonce);
        if($id === null) throw new Exception();
        $utilisateur = $this->getUtilisateurById($id);
        $utilisateur->setEstVerifie(true);
        $utilisateur->setNonce(null);
        $this->updateUtilisateur($utilisateur);
        return $utilisateur;
    }

}