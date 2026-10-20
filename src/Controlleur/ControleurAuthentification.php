<?php

namespace WebApp\Controlleur;

use Exception;
use WebApp\Exceptions\CodeExpireException;
use WebApp\Exceptions\CodeInvalideException;
use WebApp\Exceptions\InputException;
use WebApp\Exceptions\SessionExpireeException;
use WebApp\Modele\DataObject\AuthDto;
use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\DataObject\Role;
use WebApp\Modele\Repository\AuthRepository;
use WebApp\Services\A2FService;
use WebApp\Services\CookieService;
use WebApp\Services\UrlService;

class ControleurAuthentification extends Controleur
{

    private AuthRepository $authRepository;



    function __construct()
    {
        $this->authRepository = new AuthRepository();
    }


    public function authentifier(): void
    {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $tempsRestant = $this->getTempsAttenteRestant();
            if ($tempsRestant > 0) {
                $minutes = ceil($tempsRestant / 60);
                throw new Exception("Trop de tentatives échouées. Veuillez patienter encore {$minutes} minute(s).");
            }

            if (empty($login) || empty($password)) {
                throw new Exception("Veuillez renseigner votre adresse email et votre mot de passe.");
            }

            if (!filter_var($login, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Le format de l'adresse email est invalide.");
            }

            if (!$this->estFormatMotDePasseValide($password)) {
                $this->enregistrerEchecConnexion();
                throw new Exception("Le mot de passe ne respecte pas les critères de sécurité (12 caractères minimum, majuscule, minuscule, chiffre et caractère spécial).");
            }

            try {
                $auth = $this->authRepository->findAuthByEmail($login);
            } catch (Exception $e) {
                $this->enregistrerEchecConnexion();
                throw new Exception("Identifiants incorrects.");
            }

            if (!$this->verifierMotDePasse($auth, $password)) {
                $this->enregistrerEchecConnexion();
                throw new Exception("Identifiants incorrects.");
            }

            $this->reinitialiserTentatives();

            $canAccess = match ($auth->etat) {
                EtatUtilisateur::ARCHIVE => $this->gererArchivage($auth),
                EtatUtilisateur::SUSPENDU => $this->gererSuspension($auth),
                default => null
            };

            if($canAccess !== null){exit();}

            if ($auth->etat === EtatUtilisateur::INVITE) {
                $_SESSION['utilisateur_en_attente'] = $auth->id;
                header("Location: " . UrlService::generateUrl("connexion", "securite"));
                exit();
            }



            $connected = new AuthDto($auth->id, $auth->email, $auth->password, $auth->role->value, EtatUtilisateur::ACTIF->value);

            $connected->updateSession();
            $this->authRepository->updateState($_SESSION["utilisateur"]["id"], EtatUtilisateur::ACTIF);
//
//            $this->creerCookieRGPD($auth);

            if (!A2FService::verifierValidite($auth->id)) {
                header("Location: " . UrlService::generateUrl("authentification", "a2f"));
                exit();
            }


            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();

        } catch (Exception $e) {
            $this->afficherVue('connexion/connexion.php', [
                'titre' => 'Connexion - Alumni IUT',
                'erreur' => $e->getMessage(),
                'loginSaisi' => $login
            ]);
        }
    }

    function verifierA2F(): void {
        try {
            A2FService::verifierA2F();

            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();
        }catch (SessionExpireeException $e){
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
            exit();
        } catch (InputException | CodeInvalideException | CodeExpireException $e){
            $this->afficherVue('connexion/a2f.php', [
                'titre' => 'Double Authentification - Alumni IUT',
                'erreur' => $e->getMessage()
            ]);
        }catch (Exception $e){
            $this->afficherVue('connexion/a2f.php', [
                'titre' => 'Double Authentification - Alumni IUT',
                'erreur' => "Une erreur technique est survenue."
            ]);
        }
    }

    public function afficherA2F(): void
    {
        try {
            A2FService::envoyerCodeA2F();
        }catch (SessionExpireeException $e){
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
            exit();
        }catch (Exception $e){
            $_SESSION['flash_erreur'] = "Impossible de renvoyer le code pour le moment.";
        }

        $this->afficherVue('connexion/a2f.php', [
            'titre' => 'Double Authentification - Alumni IUT'
        ]);
    }

    function renvoyerA2F(): void {
        try {
            A2FService::envoyerCodeA2F();
            $_SESSION['flash_succes'] = "Un nouveau code a été envoyé à votre adresse email.";
        }catch (SessionExpireeException $e){
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
            exit();
        } catch (Exception $e) {
            $_SESSION['flash_erreur'] = "Impossible de renvoyer le code pour le moment.";
        }

        header("Location: " . UrlService::generateUrl("authentification", "afficherA2F")); // Adapte selon le nom de ta route d'affichage
        exit();
    }

    function deconnexion(): void{
        try {
            $this->authRepository->updateState($_SESSION["utilisateur"]["id"], EtatUtilisateur::INACTIF);
            unset($_SESSION['utilisateur']);
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
        }catch (Exception $e){
        }
    }

    private function estFormatMotDePasseValide(string $password): bool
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

    private function verifierMotDePasse(AuthDto $utilisateur, string $password): bool
    {
        return password_verify($password, $utilisateur->password);
    }

    private function getDelaiBlocage(int $tentatives): int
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

    protected function getLayout(): string
    {
        return 'layout.php';
    }

    private function gererArchivage(AuthDto $utilisateur) : bool
    {
        throw new Exception("Ce compte est archivé et ne peut plus être utilisé.");
    }

    private function gererSuspension(AuthDto $utilisateur): bool
    {
        throw new Exception("Ce compte a été suspendu ou désactivé.");
    }

    private function creerCookieRGPD(AuthDto $utilisateur): void
    {
        if (method_exists($utilisateur, 'getRGPD')) {
            CookieService::enregistrer("token_RGPD", $utilisateur->getRGPD());
        }
    }

    public function afficherFormulaire(): void
    {

        if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] === Role::GUEST) {
            $_SESSION['utilisateur'] = [
                'role' => Role::GUEST,
                'etat' => EtatUtilisateur::ATTENTE
            ];
        }


        $this->afficherVue('connexion/connexion.php', [
            'titre' => 'Connexion - Alumni IUT'
        ]);
    }
}
