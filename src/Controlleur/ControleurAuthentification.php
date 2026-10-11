<?php

namespace WebApp\Controlleur;

use mysql_xdevapi\Exception;
use WebApp\Modele\DataObject\EtatUtilisateur;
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
                //TODO renvoyer sur la page de connexion pré-remplis de l'email et augmenter la nb de tentaive raté avec un cooldown
                return;
            }


            if($utilisateur->hasEtat(EtatUtilisateur::REVISION)){
                //TODO ajouter l'affichage en cour de revision
                return;
            }


            //session
            $utilisateur->updateSession();

            if($utilisateur->hasEtat(EtatUtilisateur::INVITE)){
                //TODO si première connexion l'envoyé sur A2F / RGPD et changement de mot de passe
                return;
            }

            if(!isset($_COOKIE["a2f"])){
                //TODO affichage A2F si le JWT A2F
            }


            //TODO update l'état de l'utilisateur ( sauf si RGPD non signé )
            //TODO ajouter la création du cookie signé JWT

            //TODO affichage hub
        }catch (\Exception $e){

        }
    }

    protected static function getLayout(): string
    {
       return 'layout.php';
    }
}