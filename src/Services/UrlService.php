<?php

namespace WebApp\Services;

use http\Params;
use WebApp\Attributes\component\Service;
use WebApp\Lib\ConfigParser;

#[Service]
class UrlService
{
    private static  ?UrlService $instance = null;
    private bool $canAccessWithUri;
    private bool $routeSecurity;
    private ?string $baseUrl;


    private function __construct(){

        $this->canAccessWithUri = ConfigParser::getInstance()->getCanAccessWithUri() ?? false;
        $this->routeSecurity = ConfigParser::getInstance()->getSecurity() ?? true;
        $this->baseUrl = ConfigParser::getInstance()->getBaseUrl();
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