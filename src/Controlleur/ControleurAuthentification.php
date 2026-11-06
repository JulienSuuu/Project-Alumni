<?php

namespace WebApp\Controlleur;

use Exception;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Exceptions\CodeExpireException;
use WebApp\Exceptions\CodeInvalideException;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\InputException;
use WebApp\Exceptions\SessionExpireeException;
use WebApp\Lib\Session;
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
    #[PostMapping("/authentification/authentifier")]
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
                Session::getInstance()->updateUserData(['mot_de_passe_change' => false]);
            }

            if (!A2FService::verifierValidite($auth->id)) {
                Session::getInstance()->set('utilisateur_a2f', [
                    'id' => $auth->id,
                    'mail' => $auth->email,
                    'role' => $auth->role,
                    'etat' => $auth->etat,
                ]);

                A2FService::envoyerCodeA2F();

                header("Location: " . UrlService::generateUrl("authentification", "a2f"));
                exit();
            }

            ConnexionService::connectByAuth($auth);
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


    #[PostMapping("/authentification/a2f/valider")]
    function verifierA2F(): void {
        try {
            A2FService::verifierA2F();

            $infos = Session::getInstance()->get('utilisateur_a2f');

            $connected = new AuthDto($infos['id'], $infos['mail'], null ,$infos['role'], $infos['etat'], null);
            ConnexionService::updateSession($connected);

            Session::getInstance()->unset('utilisateur_a2f');

            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();
        }catch (DataNotFoundException $e){
            Session::getInstance()->flash_warning($e->getMessage());
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
            exit();
        } catch (InputException | CodeInvalideException | CodeExpireException $e){
            Session::getInstance()->flash_warning($e->getMessage());
            $this->afficherVue('connexion/a2f.php', [
                'titre' => 'Double Authentification - Alumni IUT',
            ]);
        }catch (Exception $e){
            Session::getInstance()->flash_error("Une erreur technique est survenue.");
            $this->afficherVue('connexion/a2f.php', [
                'titre' => 'Double Authentification - Alumni IUT',
            ]);
        }
    }

    #[GetMapping("/authentification/a2f")]
    public function afficherA2F(): void
    {
        if(!Session::getInstance()->exists("utilisateur_a2f")){
            Session::getInstance()->flash_error("Veuillez vous reconnecter");
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
            exit();
        }

        $this->afficherVue('connexion/a2f.php', [
            'titre' => 'Double Authentification - Alumni IUT'
        ]);
    }

    #[GetMapping("/authentification/a2f/renvoyer")]
    function renvoyerA2F(): void {
        try {
            A2FService::envoyerCodeA2F();
            Session::getInstance()->flash_success("Un nouveau code a été envoyé à votre adresse mail");
        }catch (SessionExpireeException|DataNotFoundException $e){
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
            exit();
        } catch (Exception $e) {
            Session::getInstance()->flash_warning($e->getMessage());
        }

        header("Location: " . UrlService::generateUrl("authentification", "a2f"));
        exit();
    }

    #[GetMapping("/authentification/deconnexion")]
    #[RequireStates([EtatUtilisateur::ACTIF])]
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

    #[GetMapping("/authentification/connexion")]
    public function afficherFormulaire(): void
    {
        $this->afficherVue('connexion/connexion.php', [
            'titre' => 'Connexion - Alumni IUT'
        ]);
    }

    #[GetMapping("/authentification/motdepasse/confirmer")]
    public function changerMdp(): void
    {
        $nouveauMdp = trim($_POST['nouveauMotDePasse'] ?? $_POST['nouveau'] ?? '');
        $confirmation = trim($_POST['confirmation'] ?? '');

        if (!empty($confirmation) && $nouveauMdp !== $confirmation) {
            Session::getInstance()->flash_warning("Le mot de passe ne correspond pas.");
            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();
        }

        try {
            AuthService::changerMdp($nouveauMdp);
            Session::getInstance()->updateUserData(['mot_de_passe_change' => true]);
            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();
        } catch (CodeInvalideException | InputException $e) {
            Session::getInstance()->flash_warning($e->getMessage());
            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();
        } catch (\Exception $e) {
            Session::getInstance()->flash_warning("Une erreur est survenue lors du changement de mot de passe.");
            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();
        }
    }

    #[PostMapping("/rgpd/envoyer")]
    public function envoyerPreferences(): void
    {
        try {
            $droits = $_POST;
            $user = Session::getInstance()->get('utilisateur');
            $idUtilisateur = $user["id"] ?? null;
            if (!$idUtilisateur) {
                throw new SessionExpireeException("Utilisateur non connecté");
            }

            $firstDroits = new DroitRGPD($idUtilisateur, $droits);
            DroitsRGPDRepository::enregistrerDroits($firstDroits);
            Session::getInstance()->updateUserData(['rgpd_enregistrer' => true]);

        } catch (Exception $e) {
            Session::getInstance()->flash_warning("Vous avez était déconnecté de force par erreur");
            header("Location: " . UrlService::generateUrl("authentification", "deconnexion"));
            exit();
        }

        header("Location: " . UrlService::generateUrl("hub", "index"));
        exit();
    }
}