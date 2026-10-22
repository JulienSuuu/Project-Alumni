<?php

namespace WebApp\Services;

use Exception;
use WebApp\Exceptions\InactiviteException;
use WebApp\Exceptions\CodeInvalideException;
use WebApp\Exceptions\InputException;
use WebApp\Lib\MotDePasse;
use WebApp\Modele\DataObject\AuthDto;
use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\DataObject\Utilisateur;
use WebApp\Modele\Repository\AuthRepository;
use WebApp\Modele\Repository\ConnexionBaseDeDonnees;

class AuthService
{
    private static ?AuthService $instance = null;
    private AuthRepository $repository;

    public function __construct(){
        $this->repository = new AuthRepository();
    }

    /**
     * @throws Exception
     */
    public static function verifier(string $login, string $password): AuthDto
    {
        $instance = self::getInstance();
        $instance->verifierBlocage();
        if (empty($login) || empty($password)) {
            throw new Exception("Veuillez renseigner votre adresse email et votre mot de passe.");
        }

        if (!filter_var($login, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Le format de l'adresse email est invalide.");
        }

        if (!$instance->estFormatMotDePasseValide($password)) {
            $instance->enregistrerEchecConnexion();
            throw new Exception("Le mot de passe ne respecte pas les critères de sécurité (12 caractères minimum, majuscule, minuscule, chiffre et caractère spécial).");
        }

        $auth = $instance->recupererAuth($login);

        if (!$instance->verifierMotDePasse($auth, $password)) {
            $instance->enregistrerEchecConnexion();
            throw new Exception("Identifiants incorrects.");
        }

        $instance->reinitialiserTentatives();

        return $auth;
    }


    /**
     * @throws Exception
     */
    private function recupererAuth(string $login) : AuthDto{
        try {
            $auth = self::getInstance()->repository->findAuthByEmail($login);
        } catch (Exception $e) {
            $this->enregistrerEchecConnexion();
            throw new Exception("Identifiants incorrects.");
        }

        return $auth;
    }

    /**
     * @throws InactiviteException
     */
    public static function verifierDerniereConnexion(AuthDto $auth) {

        if ($auth->etat === EtatUtilisateur::ACTIF) {
            $tempsEcoule = time() - strtotime($auth->derniereConnexion->format('Y-m-d H:i:s'));
            $an = 31536000;

            if ($tempsEcoule > $an) {
                self::getInstance()->repository->updateState($auth->id, EtatUtilisateur::INACTIF);

                $auth->etat = EtatUtilisateur::INACTIF;

                throw new InactiviteException("Votre compte a été désactivé pour inactivité.");
            }
        }
    }



    /**
     * @throws Exception
     */
    private function verifierBlocage(): void
    {
        $tempsRestant = $this->getTempsAttenteRestant();
        if ($tempsRestant > 0) {
            $minutes = ceil($tempsRestant / 60);
            throw new Exception("Trop de tentatives échouées. Veuillez patienter encore {$minutes} minute(s).");
        }
    }

    public function estFormatMotDePasseValide(string $password): bool
    {
        if (mb_strlen($password) < 12) {
            return false;
        }
        $aMajuscule = preg_match('/[A-Z]/', $password);
        $aMinuscule = preg_match('/[a-z]/', $password);
        $aChiffre = preg_match('/[0-9]/', $password);
        $aSpecial = preg_match('/[^a-zA-Z0-9]/', $password);

        return $aMajuscule && $aMinuscule && $aChiffre && $aSpecial;
    }

    private function verifierMotDePasse(AuthDto $utilisateur, string $motDePasse): bool
    {
        if (MotDePasse::verifier($motDePasse, $utilisateur->password)) {
            return true;
        }
        return password_verify($motDePasse, $utilisateur->password);
    }

    private function getDelaiBlocage(int $tentatives) : int
    {
        return match (true) {
            $tentatives < 3 => 0,
            $tentatives === 3 => 300,
            $tentatives === 4 => 900,
            $tentatives === 5 => 3600,
            default => 86400
        };
    }

    private function getTempsAttenteRestant(): int
    {
        $tentatives = $_SESSION['auth_tentatives'] ?? 0;
        $dernierEchec = $_SESSION['auth_dernier_echec'] ?? 0;

        $delaiRequis = $this->getDelaiBlocage($tentatives);
        if ($delaiRequis === 0) {
            return 0;
        }

        $tempsEcoule = time() - $dernierEchec;
        if ($tempsEcoule < $delaiRequis) {
            return $delaiRequis - $tempsEcoule;
        }

        return 0;
    }


    private function enregistrerEchecConnexion(): void
    {
        $_SESSION['auth_tentatives'] = ($_SESSION['auth_tentatives'] ?? 0) + 1;
        $_SESSION['auth_dernier_echec'] = time();
    }

    private function reinitialiserTentatives(): void
    {
        unset($_SESSION['auth_tentatives'], $_SESSION['auth_dernier_echec']);
    }


    public static function getInstance(): AuthService{
        if(is_null(self::$instance)){
            self::$instance = new AuthService();
        }
        return self::$instance;
    }

    public static function changerMdp(String $nouveau): void{
        $utilisateur = $_SESSION['utilisateur']['id'] ?? $_SESSION['utilisateur_en_attente'] ?? null;
        if(empty($nouveau)){
            throw new InputException("Renseignez le nouveau mot de passe.");
        }

        if(AuthService::getInstance()->estFormatMotDePasseValide($nouveau)){

            $nouveauMDPHache=MotDePasse::genereMDP($nouveau);

            (new AuthRepository())->mettreAJourMDP($utilisateur, $nouveauMDPHache);
            (new AuthRepository())->updateState($utilisateur, EtatUtilisateur::ACTIF);

            $_SESSION['utilisateur']['etat'] = EtatUtilisateur::ACTIF;
        }
        else {
            throw new CodeInvalideException("Le mot de passe n'est pas au bon format");
        }
    }


}