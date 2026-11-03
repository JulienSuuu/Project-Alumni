<?php

namespace WebApp\Securite;

use WebApp\Controlleur\ControleurAdministrateur;
use WebApp\Controlleur\ControleurAuthentification;
use WebApp\Controlleur\ControleurCandidature;
use WebApp\Controlleur\ControleurErreur;
use WebApp\Controlleur\ControleurHub;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\RouteurDTO;
use WebApp\Services\UrlService;

class Routeur
{
    private array $routes = [];
    private ControleurErreur $controleurErreur;
    private function addRoute(string $type, string $path, array $actions, array $roles, array $etats): void
    {
        $this->routes[$type][$path] = new RouteurDTO($path, $actions, $roles, $etats);
    }

    function get(string $path, array $actions, array $roles = [], array $etats = []): void
    {
        $this->addRoute("GET", $path, $actions, $roles, $etats);
    }

    function post(string $path, array $actions, array $roles = [], array $etats = []): void
    {
        $this->addRoute("POST", $path, $actions, $roles, $etats);
    }

    function init(): Routeur
    {
        $this->get("/authentification/connexion", [ControleurAuthentification::class, 'afficherFormulaire']);
        $this->post("/authentification/authentifier", [ControleurAuthentification::class, 'authentifier']);
        $this->get("/authentification/deconnexion", [ControleurAuthentification::class, 'deconnexion'], etats: [EtatUtilisateur::ACTIF]);
        $this->get("/authentification/changementMDP", [ControleurAuthentification::class, 'changementMDP']);
        $this->post("/authentification/motdepasse/confirmer", [ControleurAuthentification::class, 'changerMdp']);
        $this->get("/authentification/a2f", [ControleurAuthentification::class, 'afficherA2F']);
		$this->get("/authentification/a2f/renvoyer", [ControleurAuthentification::class, 'renvoyerA2F']);
		$this->post("/authentification/a2f/valider", [ControleurAuthentification::class, 'verifierA2F']);

        $this->post("/authentification/confirmer", [ControleurAuthentification::class, 'envoyerPreferences']);

        $this->get("/candidature/formulaire", [ControleurCandidature::class, 'afficherFormulaire'], etats: [EtatUtilisateur::ATTENTE]);
        $this->post("/candidature/confirmer", [ControleurCandidature::class, 'envoyerCandidature'], etats: [EtatUtilisateur::ATTENTE]);
        $this->get("/candidature/confirmation",  [ControleurCandidature::class, 'afficherConfirmation'], etats: [EtatUtilisateur::ATTENTE]);
        $this->get("/candidature/suivie", [ControleurCandidature::class, 'suivre']);
        $this->get("/candidature/traiter", [ControleurCandidature::class, 'traiterCandidature'], [Role::Departement]);

        $this->get("/hub/utilisateurs", [ControleurAdministrateur::class, 'gestionUtilisateur'], roles: [Role::AdminSystem], etats: [EtatUtilisateur::ACTIF]);
        $this->get("/hub/utilisateurs/profil", [ControleurAdministrateur::class, 'afficherCompteUtilisateur'], roles: [Role::AdminSystem], etats: [EtatUtilisateur::ACTIF]);
        $this->get("/administrateur/utilisateur/suspendre", [ControleurAdministrateur::class, 'suspendre'], roles: [Role::AdminSystem], etats: [EtatUtilisateur::ACTIF]);
        $this->get("/administrateur/utilisateur/reactiver", [ControleurAdministrateur::class, 'reactiver'], roles: [Role::AdminSystem], etats: [EtatUtilisateur::ACTIF]);

        $this->get("/hub/index", [ControleurHub::class, 'afficherIndex'], roles: [Role::Alumni, Role::AdminSystem, Role::Departement, Role::PREA], etats: [EtatUtilisateur::ACTIF, EtatUtilisateur::INVITE]);
        $this->get("/hub/me", [ControleurHub::class, 'me'], roles: [Role::Alumni, Role::AdminSystem, Role::Departement, Role::PREA] ,etats: [EtatUtilisateur::ACTIF]);
        $this->get("/hub/me/modifier", [ControleurHub::class, 'modifier'],roles: [Role::Alumni, Role::AdminSystem, Role::Departement, Role::PREA] ,etats: [EtatUtilisateur::ACTIF] );

        return $this;
    }


    function __construct()
    {
        $this->controleurErreur = new ControleurErreur("layout.php");
    }


    function traiterWithoutSecurity(string $url){
        $estConnecte = isset($_SESSION['utilisateur']) && $_SESSION['utilisateur']['role'] !== Role::GUEST;
        $redirectionSecours = [
            "controleur" => $estConnecte ? 'hub' : 'authentification',
            "action" => $estConnecte ? 'afficherIndex' : 'afficherFormulaire',
        ];

        $path = $this->parseRouteUrl($url, $estConnecte);

        $section = explode("/", $path);

        $controlleurClass = 'WebApp\Controlleur\\'."Controleur".ucfirst($section[1]);
        $method = $section[2];
        if(!class_exists($controlleurClass)){
            http_response_code(404);
            $this->controleurErreur->notFound(message: "Le controleur $controlleurClass est introuvable" , redirection: $redirectionSecours);
            exit();
        }

        if(!method_exists($controlleurClass, $method)){
            http_response_code(404);
            $this->controleurErreur->notFound("Méthode introuvable ($method)" , redirection: $redirectionSecours);
            exit();
        }


        $controlleur = new $controlleurClass();
        $controlleur->$method();
    }


    function parseRouteUrl(string $url, bool $estConnecte) : string{
        $canAccessWithUri = UrlService::canAccessWithUri();
        $security = !UrlService::hasRouteSecurity();

        if($canAccessWithUri){
            $path = parse_url($url, PHP_URL_PATH );
            if (empty($path) || $path === '/') {
                $hub = $security ? "/hub/afficherIndex" : "/hub/index";
                $auth = $security ? "/authentification/afficherFormulaire" : "/authentification/connexion";
                $path = $estConnecte ? $hub : $auth;
            }
        }
        else {
            $hub = $security ? "afficherIndex" : "index";
            $auth = $security ? "afficherFormulaire" : "connexion";

            $path = "/" . ($_REQUEST["controlleur"] ?? ($estConnecte ? "hub" : "authentification"))
                . "/" . ($_REQUEST["action"] ?? ($estConnecte ? $hub : $auth));
        }

        return $path;
    }



    function traiter(string $url, string $method) {
        $security = UrlService::hasRouteSecurity();

        if(!$security){
            $this->traiterWithoutSecurity($url);
            exit();
        }

        $estConnecte = isset($_SESSION['utilisateur']) && $_SESSION['utilisateur']['role'] !== Role::GUEST;

        $path = $this->parseRouteUrl($url, $estConnecte);

        $redirectionSecours = [
            "controleur" => $estConnecte ? 'hub' : 'authentification',
            "action" => $estConnecte ? 'index' : 'connexion'
        ];

        if(!isset($this->routes[$method][$path])){
            http_response_code(404);
            $this->controleurErreur->notFound(redirection: $redirectionSecours);
            exit();
        }


        /** @var RouteurDTO $route */
        $route = $this->routes[$method][$path];

        if(!$this->verifierRole($route, $redirectionSecours)) exit();
        if(!$this->verifierEtat($route, $redirectionSecours)) exit();

        [$controllerClass, $action] = $route->action;

        if(!class_exists($controllerClass)){
            http_response_code(404);
            $this->controleurErreur->notFound(message: "Le controleur $controllerClass est introuvable" , redirection: $redirectionSecours);
            exit();
        }

        if(!method_exists($controllerClass, $action)){
            http_response_code(404);
            $this->controleurErreur->notFound("Méthode introuvable ($action)" , redirection: $redirectionSecours);
            return;
        }

        $controller = new $controllerClass();
        $controller->$action();
    }

    /**
     * @param RouteurDTO $route
     * @return bool
     */
    private function verifierRole(RouteurDTO $route, array $redirection) : bool{
        if(!empty($route->roles)){
            try {
                $utilisateur = $_SESSION['utilisateur'] ?? null;

                if (!$utilisateur || !isset($utilisateur['role'])) {
                    http_response_code(403);
                    $this->controleurErreur->forbidden(redirection: $redirection);
                    return false;
                }

                $utilisateurRole = Role::tryFrom($utilisateur['role']->value) ?? $utilisateur['role'];

                $aLeRole = in_array($utilisateurRole, $route->roles);

                if(!$aLeRole){

                    http_response_code(403);
                    $this->controleurErreur->forbidden( redirection: $redirection);
                    return false;
                }

            } catch (\Exception $e) {
                http_response_code(403);
                $this->controleurErreur->forbidden( redirection: $redirection);
                return false;
            }
        }

        return true;
    }

    private function verifierEtat(RouteurDTO $route, array $redirection) : bool {
        if(!empty($route->etats)){
            try {
                $utilisateur = $_SESSION['utilisateur'] ?? null;
                if (!$utilisateur || !isset($utilisateur['etat'])) {
                    http_response_code(403);
                    $this->controleurErreur->forbidden(message: "vous n'avez pas d'état associé" ,redirection: $redirection);
                    return false;
                }

                $utilisateurEtat = $utilisateur['etat'];
                if(!in_array($utilisateurEtat, $route->etats, true)){
                    http_response_code(403);
                    $this->controleurErreur->forbidden( redirection: $redirection);
                    return false;
                }
            }catch (\Exception $e){
                http_response_code(403);
                $this->controleurErreur->forbidden(redirection: $redirection);
                return false;
            }
        }

        return true;
    }
}