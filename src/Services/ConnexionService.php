<?php

namespace WebApp\Services;

use Exception;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AuthDto;
use WebApp\Modele\Repository\utilisateur\extension\AuthRepository;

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

    /**
     * @throws Exception
     */
    public static function connect(AuthDto $auth) {
        $auth->updateSession();
        self::getInstance()->repository->updateDerniereConnexion($auth->id);
    }

    public static function disconnect() {
            unset($_SESSION['utilisateur']);
            session_destroy();
    }

}