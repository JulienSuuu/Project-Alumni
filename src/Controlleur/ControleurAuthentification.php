<?php

namespace WebApp\Controlleur;

use mysql_xdevapi\Exception;
use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\DataObject\Utilisateur;
use WebApp\Modele\Repository\UtilisateurRepository;
use WebApp\Services\CookieService;

class ControleurAuthentification extends ControleurGenerique
{

    static function authentifier()
    {
        try {
            $login = $_REQUEST['login'] ?? throw new Exception("Login non renseigné");
            $password = $_REQUEST['password'] ?? throw new Exception("Mot de passe non renseigné");

            $utilisateur = UtilisateurRepository::findUtilisateurByEmail($login);


            if(!self::verifierMotDePasse($utilisateur, $password)){return;}

            match ($utilisateur->getEtat()) {
                EtatUtilisateur::ARCHIVE => self::gererArchivage($utilisateur),
                EtatUtilisateur::SUSPENDU => self::gererSuspension($utilisateur),
                default => null
            };

            if ($utilisateur->getEtat() === EtatUtilisateur::INVITE) {
                $_SESSION['utilisateur_en_attente'] = $utilisateur->getId();
                header("Location: /connexion/securite");
                exit();
            }

            $utilisateur->updateSession();
			self::creerCookieRGPD($utilisateur);

            if (!isset($_COOKIE["a2f_valide"])) {
                header("Location: /connexion/a2f");
                exit();
            }

            header("Location: /hub");
            exit();

        } catch (\Exception $e) {

        }
    }

    private static function verifierMotDePasse(Utilisateur $utilisateur, string $password) : bool{
        if (!password_verify($password, $utilisateur->getMotDePasse())) {
            // TODO : Gérer l'échec (redirection, compteur de tentatives, cooldown)
            return false;
        }

        return true;
    }

    protected static function getLayout(): string
    {
       return 'layout.php';
    }

    private static function gererRevision(Utilisateur $utilisateur)
    {
    }

    private static function gererArchivage(Utilisateur $utilisateur)
    {
    }

    private static function gererSuspension(Utilisateur $utilisateur)
    {}

	private static function creerCookieRGPD(Utilisateur $utilisateur){
		CookieService::enregistrer("token_RGPD", $utilisateur->getRGPD());
	}

    public static function afficherFormulaire(): void
    {
        static::afficherVue('connexion/connexion.php', [
            'titre' => 'Connexion - Alumni IUT'
        ]);
    }
}
