<?php

namespace WebApp\Services;

use http\Params;
use WebApp\Attributes\component\Service;

#[Service]
class UrlService
{
    private static  ?UrlService $instance = null;
    private bool $canAccessWithUri;
    private bool $routeSecurity;
    private string $baseUrl;


    private function __construct(){
        $file = parse_ini_file(__DIR__ ."/../Configuration/key.ini", true, INI_SCANNER_RAW);


        if(isset($file["canAccessWithUri"])){
            $this->canAccessWithUri = $file["canAccessWithUri"] === "true";
        }else $this->canAccessWithUri = false;


        if(isset($file["routeSecurity"])){
            $this->routeSecurity = $file["routeSecurity"] === "true";
        }else $this->routeSecurity = true;

        if(isset($file["baseUrl"])){
            $this->baseUrl = $file["baseUrl"];
        }else $this->baseUrl = "";
    }


    public static function getInstance(): UrlService{
        if(self::$instance == null){
            self::$instance = new UrlService();
        }

        return self::$instance;
    }

    public static function canAccessWithUri(): bool {return self::getInstance()->canAccessWithUri;}
    public static function hasRouteSecurity(): bool {return self::getInstance()->routeSecurity;}
    public static function baseUrl() : string {return self::getInstance()->baseUrl;}



    public static function generateUrl(string $controlleur, string $action, array $params = []) : string {
        if(self::getInstance()->canAccessWithUri){
            return "/".$controlleur."/".$action.(!empty($params) ? "?".http_build_query($params):"");
        }

        return "/index.php?controlleur=" . $controlleur . "&action=" . $action . (!empty($params) ? "&".http_build_query($params): "");
    }

}