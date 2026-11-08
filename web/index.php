<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
// Initialisation de l'autoloader
$chargeurDeClasse = new \WebApp\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
$chargeurDeClasse->addNamespace('WebApp', __DIR__ . '/../src');

session_start([
    'cookie_lifetime' => 0,
    'cookie_secure' => false,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);


use WebApp\Securite\routeur\Routeur;
use WebApp\Services\UrlService;

$loader = new \WebApp\Securite\InstanceLoader();

$routeur = (new Routeur($loader))->init();
$routeur->traiter(UrlService::canAccessWithUri()? $_SERVER["REQUEST_URI"] : $_SERVER["QUERY_STRING"], $_SERVER["REQUEST_METHOD"]);