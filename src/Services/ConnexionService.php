<?php

namespace WebApp\Services;

use WebApp\Modele\DataObject\AuthDto;
use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\Repository\AuthRepository;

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

    public static function connect(AuthDto $auth) {
        $auth->updateSession();
        self::getInstance()->repository->updateState($auth->id, EtatUtilisateur::ACTIF);
    }

    public static function disconnect() {
            self::getInstance()->repository->updateState($_SESSION["utilisateur"]["id"], EtatUtilisateur::INACTIF);
            unset($_SESSION['utilisateur']);
    }

}