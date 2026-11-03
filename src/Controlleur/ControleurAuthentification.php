<?php

namespace WebApp\Controlleur;

use Exception;
use WebApp\Exceptions\CodeExpireException;
use WebApp\Exceptions\CodeInvalideException;
use WebApp\Exceptions\InputException;
use WebApp\Exceptions\SessionExpireeException;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AuthDto;
use WebApp\Modele\DataObject\entity\utilisateur\extension\DroitRGPD;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\extension\AuthRepository;
use WebApp\Modele\Repository\utilisateur\extension\DroitsRGPDRepository;
use WebApp\Services\A2FService;
use WebApp\Services\AuthService;
use WebApp\Services\ConnexionService;
use WebApp\Services\CookieService;
use WebApp\Services\UrlService;

class ControleurAuthentification extends Controleur
{
    public function authentifier(): void
    {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $auth = AuthService::verifier($login, $password);

            match ($auth->etat) {
                EtatUtilisateur::ARCHIVE => $this->gererArchivage($auth),
                EtatUtilisateur::SUSPENDU => $this->gererSuspension($auth),
                default => null
            };

            if ($auth->etat === EtatUtilisateur::INVITE) {
                $connected = new AuthDto($auth->id, $auth->email, $auth->password, $auth->role->value, EtatUtilisateur::INVITE->value, date("Y-m-d H:i:s"));
                ConnexionService::connect($connected);
                $_SESSION['utilisateur']['mot_de_passe_change'] = false;
                header("Location: " . UrlService::generateUrl("hub", "index"));
                exit();
            }

            if (!A2FService::verifierValidite($auth->id)) {
                $_SESSION['utilisateur_a2f'] = [
                    'id' => $auth->id,
                    'mail' => $auth->email,
                    'role' => $auth->role->value
                ];
                A2FService::envoyerCodeA2F();

                header("Location: " . UrlService::generateUrl("authentification", "a2f"));
                exit();
            }

            $connected = new AuthDto($auth->id, $auth->email, $auth->password, $auth->role->value, EtatUtilisateur::ACTIF->value, date("Y-m-d H:i:s"));
            ConnexionService::connect($connected);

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

            $infos = $_SESSION['utilisateur_a2f'];

            $connected = new AuthDto($infos['id'], $infos['mail'], null ,$infos['role'], EtatUtilisateur::ACTIF->value, date("Y-m-d h:i:s"));
            ConnexionService::connect($connected);

            unset($_SESSION['utilisateur_a2f']);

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
                'erreur' => "Une erreur technique est survenue. {$e->getMessage()}"
            ]);
        }
    }

    public function afficherA2F(): void
    {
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

        header("Location: " . UrlService::generateUrl("authentification", "a2f"));
        exit();
    }

    function deconnexion(): void{
        try {
            ConnexionService::disconnect();
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
        }catch (Exception $e){
        }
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

    public function changerMdp(): void
    {
        $nouveauMdp = trim($_POST['nouveauMotDePasse'] ?? $_POST['nouveau'] ?? '');
        $confirmation = trim($_POST['confirmation'] ?? '');

        if (!empty($confirmation) && $nouveauMdp !== $confirmation) {
            $_SESSION['flash_erreur'] = "Les deux mots de passe ne correspondent pas.";
            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();
        }

        try {
            AuthService::changerMdp($nouveauMdp);
            $_SESSION['utilisateur']['mot_de_passe_change'] = true;
            header("Location: " . UrlService::generateUrl("hub", "index"));

            exit();
        } catch (CodeInvalideException | InputException $e) {
            $_SESSION['flash_erreur'] = $e->getMessage();
            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();
        } catch (\Exception $e) {
            $_SESSION['flash_erreur'] = "Une erreur est survenue lors du changement de mot de passe.";
            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();
        }
    }

    public function envoyerPreferences(): void
    {
        try {
            $droits = $_POST;

            $idUtilisateur = $_SESSION['utilisateur']['id'] ?? null;
            if (!$idUtilisateur) {
                throw new SessionExpireeException("Utilisateur non connecté");
            }

            $firstDroits = new DroitRGPD($idUtilisateur, $droits);
            DroitsRGPDRepository::enregistrerDroits($firstDroits);

            (new AuthRepository())->updateState($idUtilisateur, EtatUtilisateur::ACTIF);

            $_SESSION['utilisateur']['etat'] = EtatUtilisateur::ACTIF;

        } catch (Exception $e) {
            header("Location: " . UrlService::generateUrl("authentification", "deconnexion"));
            exit();
        }

        header("Location: " . UrlService::generateUrl("hub", "index"));
        exit();
    }

    public function changementMDP(): void
    {
        self::afficherVue('connexion/changementMDP.php',[
            'titre' => 'Changement de mot de passe',
        ]);
    }
}