<?php

namespace WebApp\Controlleur;

class ControleurAuthentification extends ControleurGenerique
{

    static function authentifier()
    {
        try {
            $login = $_SERVER['login'];
            $password = $_SERVER['password'];

            //TODO mettre en place récupération et vérification mot de passe et update session


        }catch (\Exception $e){

        }
    }

    protected static function getLayout(): string
    {
       return 'layout.php';
    }
}