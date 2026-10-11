<?php

namespace WebApp\Controlleur;

use mysql_xdevapi\Exception;
use WebApp\Modele\DataObject\Utilisateur;
use WebApp\Modele\Repository\UtilisateurRepository;

class ControleurAuthentification extends ControleurGenerique
{

    static function authentifier()
    {
        try {
            $login = $_REQUEST['login'] ?? throw new Exception("Login non renseigné");
            $password = $_REQUEST['password'] ?? throw new Exception("Mot de passe non renseigné");

            $utilisateur = UtilisateurRepository::findUtilisateurByEmail($login);

            $hashPassword = $utilisateur->getMotDePasse();

            if(!password_verify($password, $hashPassword)){


                return;
            }
            //TODO update l'état de l'utilisateur ( sauf si RGPD non signé )
            //TODO ajouter la création du cookie signé JWT et update session
            //TODO si premierè connexion l'envoyé sur A2F / RGPD et changement de mot de passe
            //TODO affichage soit A2F si le JWT A2F ou RGPD n'est pas là soit directement le hub ( et sinon le RGPD a signé )
        }catch (\Exception $e){

        }
    }

    protected static function getLayout(): string
    {
       return 'layout.php';
    }
}