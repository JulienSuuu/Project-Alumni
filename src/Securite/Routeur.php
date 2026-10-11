<?php

namespace WebApp\Securite;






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
    function get(string $path, array $actions, array $roles) {
        $this->addRoute("GET", $path, $actions, $roles);
    }

    /**
     * @param string $path
     * @param array $actions
     * @param Role[] $roles
     * @return void
     */
    function post(string $path, array $actions, array $roles)
    {
        $this->addRoute("POST", $path, $actions, $roles);
    }

    function traiter(string $url, string $method) {
        $path = parse_url($url, PHP_URL_PATH);

        if(!isset($this->routes[$method][$path])){
            http_response_code(404);
            return;
        }

        /**
         * @var RouteurDTO $route
         */
        $route = $this->routes[$method][$path];

        if(!empty($route->roles)){
            try {
                $utilisateur = $_SESSION['utilisateur'];
                $utilisateurRoles = Role::fromArray($utilisateur['roles']);

                if(!in_array($utilisateurRoles, $route->roles)){
                    http_response_code(403);
                    return;
                }

                [$controllerClass, $action] = $route->action;

                $class = "WebApp\\Controlleur\\"."Controleur".ucfirst($controllerClass);



                if(!class_exists($class)){
                    http_response_code(404);
                    return;
                }

                if(!method_exists($class, $action)){
                    http_response_code(404);
                    return;
                }

                $controller = new $class();
                $controller->$action();
            }catch (\Exception $e){
                //TODO mettre en place la page connexion
            }
        }
    }

}