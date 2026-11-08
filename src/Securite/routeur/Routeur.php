<?php

namespace WebApp\Securite\routeur;


use WebApp\Controlleur\ControleurErreur;
use WebApp\Exceptions\CodeInvalideException;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\RouteurDTO;
use WebApp\Securite\InstanceLoader;
use WebApp\Services\UrlService;

class Routeur
{
    /**
     * @var RouteurDTO[][]
     */
    private array $routes = [];
    private ControleurErreur $controleurErreur;
    private InstanceLoader $instanceLoader;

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
        $this->routes = RoutesLoader::getRoutes();

        return $this;
    }


    function __construct(InstanceLoader $instanceLoader)
    {
        $this->controleurErreur = new ControleurErreur("layout.php");
        $this->instanceLoader = $instanceLoader;

    }


    function traiterWithoutSecurity(string $url){
        $estConnecte = Session::getInstance()->exists("utilisateur");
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

        $estConnecte = Session::getInstance()->exists("utilisateur");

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

        try {
            $controller = $this->instanceLoader->get($controllerClass);
            $controller->$action();
        }catch (\Exception $e){
            $this->controleurErreur->notFound($e->getMessage(), redirection: $redirectionSecours);
        }
    }

    /**
     * @param RouteurDTO $route
     * @return bool
     */
    private function verifierRole(RouteurDTO $route, array $redirection) : bool{
        if(!empty($route->roles)){
            try {
                $utilisateur = Session::getInstance()->get("utilisateur");


                if (!isset($utilisateur['role'])) {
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
                $this->controleurErreur->forbidden(message: $e->getMessage(), redirection: $redirection);
                return false;
            }
        }

        return true;
    }

    private function verifierEtat(RouteurDTO $route, array $redirection) : bool {
        if(!empty($route->etats)){
            try {
                $utilisateur = Session::getInstance()->get("utilisateur");
                if (!isset($utilisateur['etat'])) {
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