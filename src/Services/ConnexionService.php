<?php

namespace WebApp\Services;

use Exception;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\base\SessionUser;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AuthDto;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\Repository\utilisateur\extension\AuthRepository;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;

class ConnexionService
{
    private static ?ConnexionService $instance  = null;
    private AuthRepository $repository;

    public function __construct(){$this->repository = new AuthRepository();}

    public static function getInstance() : ConnexionService{
        if(self::$instance == null){
            self::$instance = new ConnexionService();
        }

        return self::$instance;
    }

    public static function updateDateConnexion(string $id): void
    {
        self::getInstance()->repository->updateDerniereConnexion($id);
    }

    public static function updateSession(SessionUser $sessionUser): void{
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
    public static function connectByAuth(AuthDto $auth) {
        self::updateSession($auth);
        self::updateDateConnexion($auth->id);
    }

    public static function connectByUser(Utilisateur $utilisateur) {
        self::updateSession($utilisateur);
        self::updateDateConnexion($utilisateur->id);
    }

    public static function updateUserState(string $id, EtatUtilisateur $newState) {
        self::getInstance()->repository->updateState($id, $newState);
    }

    public static function disconnect() {
            Session::getInstance()->disconnect();
    }

}