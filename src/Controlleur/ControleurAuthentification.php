<?php

namespace WebApp\Controlleur;

use Exception;
use WebApp\Attributes\component\Controler;
use WebApp\Attributes\component\Hydrator;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Exceptions\CodeExpireException;
use WebApp\Exceptions\CodeInvalideException;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\InputException;
use WebApp\Exceptions\SessionExpireeException;
use WebApp\Exceptions\ValidationException;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AuthDto;
use WebApp\Modele\DataObject\entity\utilisateur\extension\DroitRGPD;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\Form\AuthentificationDtoForm;
use WebApp\Modele\DataObject\Form\PasswordUpdateDtoForm;
use WebApp\Modele\Repository\utilisateur\extension\DroitsRGPDRepository;
use WebApp\Services\A2FService;
use WebApp\Services\AuthService;
use WebApp\Services\ConnexionService;
use WebApp\Services\CookieService;
use WebApp\Validator\Hydrator\FormHydrator;

#[Controler]
class ControleurAuthentification extends Controleur
{
    private AuthService $authService;
    private A2FService $a2fService;

    public function __construct(
        AuthService                           $authService,
        A2FService                            $a2fService,
        private readonly DroitsRGPDRepository $droitsRGPDRepository,
        private readonly ConnexionService     $connexionService,
        private readonly FormHydrator $hydrator
    ){
        $this->authService = $authService;
        $this->a2fService = $a2fService;
    }


    #[PostMapping("/authentification/authentifier")]
    public function authentifier(): void
    {
        $form = $this->hydrator->hydrate(AuthentificationDtoForm::class, $_POST);

        try {
            $auth = $this->authService->verifier($form);

            match ($auth->etat) {
                EtatUtilisateur::ARCHIVE => $this->gererArchivage($auth),
                EtatUtilisateur::SUSPENDU => $this->gererSuspension($auth),
                default => null
            };

            if ($auth->etat === EtatUtilisateur::INVITE) {
                Session::getInstance()->updateUserData(['mot_de_passe_change' => false]);
            }

            if (!$this->a2fService->verifierValidite($auth->id)) {
                Session::getInstance()->set('utilisateur_a2f', [
                    'id' => $auth->id,
                    'mail' => $auth->email,
                    'role' => $auth->role,
                    'etat' => $auth->etat,
                ]);

                $this->a2fService->envoyerCodeA2F();

                $this->redirect("authentification", "a2f");
            }

            $this->connexionService->connectByAuth($auth);
            $this->redirectToHomePage();
        }
        catch (ValidationException $e) {
            Session::getInstance()->set('errors', $e->errors);
            Session::getInstance()->set('login_saisi', $form->login);
            $this->redirectToConnexionPage();
        }
        catch (Exception $e) {
            Session::getInstance()->flash_error($e->getMessage());
            Session::getInstance()->set('login_saisi', $form->login);
            $this->redirectToConnexionPage();
        }
    }


    #[PostMapping("/authentification/a2f/valider")]
    function verifierA2F(): void {
        try {
            $this->a2fService->verifierA2F();

            $infos = Session::getInstance()->get('utilisateur_a2f');

            $connected = new AuthDto($infos['id'], $infos['mail'], null ,$infos['role'], $infos['etat'], null);
            $this->connexionService->updateSession($connected);

            Session::getInstance()->unset('utilisateur_a2f');

            $this->redirectToHomePage();
        }
        catch (DataNotFoundException $e){
            Session::getInstance()->flash_warning($e->getMessage());
            $this->redirectToConnexionPage();
        }
        catch (InputException | CodeInvalideException | CodeExpireException $e){
            Session::getInstance()->flash_warning($e->getMessage());
            $this->redirect("authentification", "a2f");
        }
        catch (Exception $e){
            Session::getInstance()->flash_error("Une erreur technique est survenue.");
            $this->redirect("authentification", "a2f");
        }
    }

    #[GetMapping("/authentification/a2f")]
    public function afficherA2F(): void
    {
        if(!Session::getInstance()->exists('utilisateur_a2f')){
            Session::getInstance()->flash_error("Veuillez vous reconnecter");
            $this->redirectToConnexionPage();
        }

        $this->afficherVue('connexion/a2f.php', [
            'titre' => 'Double Authentification - Alumni IUT'
        ]);
    }

    #[GetMapping("/authentification/a2f/renvoyer")]
    function renvoyerA2F(): void {
        try {
            $this->a2fService->envoyerCodeA2F();
            Session::getInstance()->flash_success("Un nouveau code a été envoyé à votre adresse mail");
        }
        catch (SessionExpireeException|DataNotFoundException $e){
            $this->redirectToConnexionPage();
        }
        catch (Exception $e) {
            Session::getInstance()->flash_warning($e->getMessage());
        }

        $this->redirect("authentification", "a2f");
    }

    #[GetMapping("/authentification/deconnexion")]
    #[RequireActif]
    function deconnexion(): void{
        try {
            $this->connexionService->disconnect();
            $this->redirectToConnexionPage();
        }catch (Exception $e){}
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
        $loginSaisi = Session::getInstance()->getOrNull('login_saisi') ?? '';
        $errors = Session::getInstance()->getOrNull('errors') ?? [];

        Session::getInstance()->unset('login_saisi');
        Session::getInstance()->unset('errors');

        $this->afficherVue('connexion/connexion.php', [
            'titre' => 'Connexion - Alumni IUT',
            'loginSaisi' => $loginSaisi,
            'errors' => $errors
        ]);
    }

    #[PostMapping("/authentification/motdepasse/confirmer")]
    public function changerMdp(): void
    {
        $form = $this->hydrator->hydrate(PasswordUpdateDtoForm::class, $_POST);
        try {
            $this->authService->validerChangementMdp($form);
            $this->authService->genererEtStockerNouveauMotDePasse($form);
            Session::getInstance()->updateUserData(['mot_de_passe_change' => true]);
            $this->redirectToHomePage();
        }
        catch (ValidationException $e){
            Session::getInstance()->set('errors', $e->errors);
            $this->redirectToHomePage();
        }
        catch (CodeInvalideException | InputException $e) {
            Session::getInstance()->flash_warning($e->getMessage());
            $this->redirectToHomePage();
        }
        catch (\Exception $e) {
            Session::getInstance()->flash_warning("Une erreur est survenue lors du changement de mot de passe.");
            $this->redirectToHomePage();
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
            $this->droitsRGPDRepository->enregistrerDroits($firstDroits);
            Session::getInstance()->updateUserData(['rgpd_enregistrer' => true]);
        }
        catch (Exception $e) {
            Session::getInstance()->flash_error("Vous avez était déconnecté de force dû à une erreur interne");
            $this->redirect("authentification", "deconnexion");
        }

        $this->redirectToHomePage();
    }
}