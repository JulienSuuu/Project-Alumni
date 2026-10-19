<?php

namespace WebApp\Services;

use http\Params;

class UrlService
{
    private static  ?UrlService $instance = null;
    private bool $canAccessWithUri;
    private bool $routeSecurity;


    private function __construct(){
        $file = parse_ini_file(__DIR__ ."/../Configuration/key.ini", true, INI_SCANNER_RAW);


        $this->canAccessWithUri = $file["canAccessWithUri"] === "true" ?? false;
        $this->routeSecurity = $file["routeSecurity"] === "true" ?? true;
    }


    public static function getInstance(): UrlService{
        if(self::$instance == null){
            self::$instance = new UrlService();
        }

        return self::$instance;
    }

    public static function canAccessWithUri(): bool {return self::getInstance()->canAccessWithUri;}
    public static function hasRouteSecurity(): bool {return self::getInstance()->routeSecurity;}

    public static function generateUrl(string $controlleur, string $action, array $params = []) : string {
        if(self::getInstance()->canAccessWithUri){
            return "/".$controlleur."/".$action.(!empty($params) ? "?".http_build_query($params):"");
        }

        return "/index.php?controlleur=" . $controlleur . "&action=" . $action . (!empty($params) ? "&".http_build_query($params): "");
    }

}