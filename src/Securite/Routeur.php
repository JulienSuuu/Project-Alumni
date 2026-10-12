<?php

namespace WebApp\Securite;

use WebApp\Controlleur\ControleurCandidature;
use WebApp\Modele\DataObject\Role;
use WebApp\Modele\DataObject\RouteurDTO;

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
     * @return void
     */
    private function addRoute(string $type, string $path, array $actions, array $roles){
        $this->routes[$type][$path] = new RouteurDTO($path, $actions, $roles);
    }

    /**
     * @param string $path
     * @param array $actions
     * @param Role[] $roles
     * @return void
     */
    function get(string $path, array $actions, array $roles = []) {
        $this->addRoute("GET", $path, $actions, $roles);
    }

    /**
     * @param string $path
     * @param array $actions
     * @param Role[] $roles
     * @return void
     */
    function post(string $path, array $actions, array $roles = [])
    {
        $this->addRoute("POST", $path, $actions, $roles);
    }


    function init() : Routeur{
        $this->get("/candidature/formulaire", array(ControleurCandidature::class, 'afficherFormulaire'));
        $this->post("/candidature/confirmation", array(ControleurCandidature::class, 'afficherConfirmation'));
        $this->post("/candidature/traitement", [ControleurCandidature::class, 'traiterCandidature'], [Role::Departement]);

        return $this;
    }




    function traiter(string $url, string $method) {
        $path = parse_url($url, PHP_URL_PATH);

        if(!isset($this->routes[$method][$path])){
            http_response_code(404);
            echo "Erreur 404 : Route introuvable";
            return;
        }

        /** @var RouteurDTO $route */
        $route = $this->routes[$method][$path];

        if(!empty($route->roles)){
            try {
                $utilisateur = $_SESSION['utilisateur'] ?? null;

                if (!$utilisateur || !isset($utilisateur['roles'])) {
                    http_response_code(403);
                    echo "Erreur 403 : Accès refusé";
                    return;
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
                    return;
                }
                
            } catch (\Exception $e) {
                http_response_code(403);
                echo "Erreur 403 : Accès refusé";
                return;
            }
        }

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
}