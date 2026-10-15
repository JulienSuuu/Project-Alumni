<?php

namespace WebApp\Services;

class UrlService
{
    private static  ?UrlService $instance = null;
    private bool $canAccessWithUri;


    private function __construct(){
        $file = parse_ini_file(__DIR__ ."/../Configuration/key.ini", true, INI_SCANNER_RAW);

        $this->canAccessWithUri = $file['canAccessWithUri'] === "true";
    }


    public static function getInstance(): UrlService{
        if(self::$instance == null){
            self::$instance = new UrlService();
        }

        return self::$instance;
    }

    public static function canAccessWithUri(): bool {return self::getInstance()->canAccessWithUri;}



}