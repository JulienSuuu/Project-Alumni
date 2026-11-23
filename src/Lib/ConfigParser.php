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
    private function __construct()
    {
        $file = parse_ini_file(__DIR__ . "/../Configuration/ConfigApp.ini", false, INI_SCANNER_TYPED);
        if ($file === false) {
            return;
        }

        $this->config = $file;
        $this->security = (bool) ($file["routeSecurity"] ?? true);
        $this->canAccessWithUri = (bool) ($file["canAccessWithUri"] ?? false);
        $this->isDebug = (bool) ($file["isDebug"] ?? false);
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

    public function getContent(string $key): mixed {
        return $this->config[$key] ?? null;
    }

    public function findConfigValue(string $key): mixed
    {
        $config = $this->getConfig();

        if (array_key_exists($key, $config)) {
            return $config[$key];
        }

        if (str_contains($key, '.')) {
            [$section, $subKey] = explode('.', $key, 2);
            if (isset($config[$section]) && is_array($config[$section])) {
                return $config[$section][$subKey] ?? null;
            }
        }

        return null;
    }
}