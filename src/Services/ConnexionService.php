<?php

namespace WebApp\Services;

use Exception;
use WebApp\Attributes\component\Service;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\base\SessionUser;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AuthDto;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\Repository\utilisateur\extension\AuthRepository;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;

#[Service]
class ConnexionService
{

    public function __construct(private AuthRepository $repository){}



    public function updateDateConnexion(string $id): void
    {
        $this->repository->updateDerniereConnexion($id);
    }

    public function updateSession(SessionUser $sessionUser): void{
        if(session_status() == PHP_SESSION_NONE){
            session_start([
                'cookie_lifetime' => 0,
                'cookie_secure' => false,
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
            ]);
        }

        session_regenerate_id(true);

        $sessionUser->updateSession();
    }

    /**
     * @throws Exception
     */
    public function connectByAuth(AuthDto $auth) {
        $this->updateSession($auth);
        $this->updateDateConnexion($auth->id);
    }

    public function connectByUser(Utilisateur $utilisateur) {
        $this->updateSession($utilisateur);
        $this->updateDateConnexion($utilisateur->id);
    }

    public  function updateUserState(string $id, EtatUtilisateur $newState) {
        $this->repository->updateState($id, $newState);
    }

    public function disconnect() {
        Session::getInstance()->disconnect();
    }

}