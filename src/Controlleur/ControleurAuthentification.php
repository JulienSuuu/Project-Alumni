<?php

namespace WebApp\Controlleur;

use mysql_xdevapi\Exception;
use WebApp\Modele\DataObject\AuthDto;
use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\DataObject\Utilisateur;
use WebApp\Modele\Repository\AlumniRepository;
use WebApp\Modele\Repository\AuthRepository;
use WebApp\Modele\Repository\UtilisateurRepository;
use WebApp\Services\CookieService;
use WebApp\Services\UtilisateurRepositoryService;

class ControleurAuthentification extends ControleurGenerique
{

    static function authentifier()
    {
        try {
            $login = $_REQUEST['login'] ?? throw new Exception("Login non renseigné");
            $password = $_REQUEST['password'] ?? throw new Exception("Mot de passe non renseigné");

            $auth = (new AuthRepository()->findAuthByEmail($login));



            if(!self::verifierMotDePasse($auth, $password)){return;}

            match ($auth->etat) {
                EtatUtilisateur::ARCHIVE => self::gererArchivage($auth),
                EtatUtilisateur::SUSPENDU => self::gererSuspension($auth),
                default => null
            };

            if ($auth->etat === EtatUtilisateur::INVITE) {
                header("Location: /connexion/securite");
                exit();
            }

            $auth->updateSession();
			self::creerCookieRGPD($auth);

            if (!isset($_COOKIE["a2f_valide"])) {
                header("Location: /connexion/a2f");
                exit();
            }

            header("Location: /hub");
            exit();

        } catch (\Exception $e) {

        }
    }

    private static function verifierMotDePasse(AuthDto $utilisateur, string $password) : bool{
        if (!password_verify($password, $utilisateur->password)) {
            // TODO : Gérer l'échec (redirection, compteur de tentatives, cooldown)
            return false;
        }

        return true;
    }

    protected static function getLayout(): string
    {
       return 'layout.php';
    }

    private static function gererRevision(AuthDto $utilisateur)
    {
    }

    private static function gererArchivage(AuthDto $utilisateur)
    {
    }

    private static function gererSuspension(AuthDto $utilisateur)
    {}

	private static function creerCookieRGPD(AuthDto $utilisateur){
		CookieService::enregistrer("token_RGPD", $utilisateur->getRGPD());
	}

    public static function afficherFormulaire(): void
    {
        static::afficherVue('connexion/connexion.php', [
            'titre' => 'Connexion - Alumni IUT'
        ]);
    }
}
