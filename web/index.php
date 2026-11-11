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

$isDebug = true;
$srcPath = __DIR__ . '/../src';
$cacheDir = __DIR__ . '/../var/cache';


$loader = new \WebApp\Loader\ServiceLoader();
$handler = new \WebApp\Loader\Registry\ComponentRegistry($isDebug, $srcPath, $cacheDir) ;
$handler->resolve(\WebApp\Securite\Handler\base\HandlerInterface::class);
$loader->set(\WebApp\Loader\Registry\ComponentRegistry::class, $handler);


$routeur = (new Routeur($loader))->init();
$routeur->traiter(UrlService::canAccessWithUri()? $_SERVER["REQUEST_URI"] : $_SERVER["QUERY_STRING"], $_SERVER["REQUEST_METHOD"]);