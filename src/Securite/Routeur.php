<?php

namespace WebApp\Securite;

use WebApp\Controlleur\ControleurCandidature;
use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\DataObject\Role;
use WebApp\Modele\DataObject\RouteurDTO;
use WebApp\Services\UrlService;

class Routeur
{
    /**
     * @var RouteurDTO[]
     */
    private array $routes = [];

    /**
     * @param string $type
     * @param string $path
     * @param array $actions
     * @param Role[] $roles
     * @param EtatUtilisateur[] $etats
     * @return void
     */
    private function addRoute(string $type, string $path, array $actions, array $roles, array $etats){
        $this->routes[$type][$path] = new RouteurDTO($path, $actions, $roles, $etats);
    }

    /**
     * @param string $path
     * @param array $actions
     * @param Role[] $roles
     * @param EtatUtilisateur[] $etats
     * @return void
     */
    function get(string $path, array $actions, array $roles = [], array $etats = []) {
        $this->addRoute("GET", $path, $actions, $roles, $etats);
    }

    /**
     * @param string $path
     * @param array $actions
     * @param Role[] $roles
     * @param EtatUtilisateur[] $etats
     * @return void
     */
    function post(string $path, array $actions, array $roles = [], array $etats = [])
    {
        $this->addRoute("POST", $path, $actions, $roles, $etats);
    }


    function init() : Routeur{
        $this->get("/candidature/formulaire", array(ControleurCandidature::class, 'afficherFormulaire'), etats: [EtatUtilisateur::ATTENTE]);
        $this->post("/candidature/confirmer", array(ControleurCandidature::class, 'envoyerCandidature'), etats: [EtatUtilisateur::ATTENTE]);
        $this->post("/candidature/traitement", [ControleurCandidature::class, 'traiterCandidature'], [Role::Departement]);

        return $this;
    }




    function traiter(string $url, string $method) {
        $canAccessWithUri = UrlService::canAccessWithUri();

        if($canAccessWithUri){
            $path = parse_url($url, PHP_URL_PATH );
        }
        else {
            $path = "/" . ($_REQUEST["controlleur"] ?? "authentification") . "/" . ($_REQUEST["action"] ?? "connexion");
        }

        if(!isset($this->routes[$method][$path])){
            http_response_code(404);
            echo "Erreur 404 : La route $path n'existe pas";
            return;
        }


        /** @var RouteurDTO $route */
        $route = $this->routes[$method][$path];

        if(!$this->verifierRole($route)) exit();
        if(!$this->verifierEtat($route)) exit();

        [$controllerClass, $action] = $route->action;

        if(!class_exists($controllerClass)){
            http_response_code(404);
            echo "Erreur 404 : Contrôleur introuvable ($controllerClass)";
            return;
        }

        if(!method_exists($controllerClass, $action)){
            http_response_code(404);
            echo "Erreur 404 : Méthode introuvable ($action)";
            return;
        }

        $controller = new $controllerClass();
        $controller->$action();
    }

    /**
     * @param RouteurDTO $route
     * @return bool
     */
    private function verifierRole(RouteurDTO $route) : bool{
        if(!empty($route->roles)){
            try {
                $utilisateur = $_SESSION['utilisateur'] ?? null;

                if (!$utilisateur || !isset($utilisateur['roles'])) {
                    http_response_code(403);
                    echo "Erreur 403 : Accès refusé";
                    exit();
                }

                $utilisateurRoles = Role::fromArray($utilisateur['roles']);

                $aLeRole = false;

                foreach ($utilisateurRoles as $userRole) {
                    if (in_array($userRole, $route->roles, true)) {
                        $aLeRole = true;
                        break;
                    }
                }

                if(!$aLeRole){
                    http_response_code(403);
                    echo "Erreur 403 : Accès refusé";
                    return false;
                }

            } catch (\Exception $e) {
                http_response_code(403);
                echo "Erreur 403 : Accès refusé";
                return false;
            }
        }

        return true;
    }

    private function verifierEtat(RouteurDTO $route) : bool {
        if(!empty($route->etats)){
            try {
                $utilisateur = $_SESSION['utilisateur'] ?? null;
                if (!$utilisateur || !isset($utilisateur['etat'])) {
                    http_response_code(403);
                    echo "Erreur 403 : vous n'avez pas d'état associé, veuillez réouvrir une nouvelle page";
                    return false;
                }

                $utilisateurEtat = $utilisateur['etat'];
                if(!in_array($utilisateurEtat, $route->etats, true)){
                    http_response_code(403);
                    echo "Erreur 430 : vous n'avez plus l'autorisation d'entrer sur cette page";
                    return false;
                }
            }catch (\Exception $e){
                http_response_code(403);
                echo "Erreur 403 : Accès refusé";
                return false;
            }
        }

        return true;
    }
}