<?php

namespace WebApp\Lib;


class ConfigParser
{
    private ?bool $security;
    private ?bool $canAccessWithUri;
    private ?string $baseUrl;
    private ?string $poivre;

    private ?bool $isDebug;

    private array $config;
    private static ?ConfigParser $instance = null;
    private function __construct(){
        $file = parse_ini_file(__DIR__ . "/../Configuration/ConfigApp.ini");
        if($file === false){
            return;
        }
        $this->config = $file;
        $this->security = !isset($file["routeSecurity"]) || $file["routeSecurity"] === "true";
        $this->canAccessWithUri = isset($file["canAccessWithUri"]) && $file["canAccessWithUri"] === "true";
        $this->isDebug = isset($file["isDebug"]) && $file["isDebug"] === "true";
        $this->baseUrl = $file["baseUrl"] ?? null;
        $this->poivre = $file["poivre"] ?? null;
    }

    /**
     * @return ConfigParser|null
     */
    public static function getInstance(): ?ConfigParser
    {
        if(is_null(self::$instance)){
            self::$instance = new ConfigParser();
        }

        return self::$instance;
    }

    /**
     * @return string|null
     */
    public function getBaseUrl(): ?string
    {
        return $this->baseUrl;
    }

    /**
     * @return bool|null
     */
    public function getCanAccessWithUri(): ?bool
    {
        return $this->canAccessWithUri;
    }

    /**
     * @return array
     */
    public function getConfig(): array
    {
        return $this->config;
    }

    public function getSecurity(): ?bool{
        return $this->security;
    }

    public function isDebug(): ?bool{
        return $this->isDebug;
    }

    public function getPoivre(): ?string{
        return $this->poivre;
    }

    public function getContent(string $key): ?string {
        return $this->config[$key] ?? null;
    }
}