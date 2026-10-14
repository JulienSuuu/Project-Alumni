<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
// Initialisation de l'autoloader
$chargeurDeClasse = new \WebApp\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
$chargeurDeClasse->addNamespace('WebApp', __DIR__ . '/../src');



session_start();

use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\DataObject\Role;
use WebApp\Securite\Routeur;

$file = parse_ini_file(__DIR__ . "/key.ini", true, INI_SCANNER_RAW);

$canAccessWithUri = $file["canAccessWithUri"] === "true";




$_SESSION['utilisateur'] = [
    'roles' => array(Role::USER),
    'etat' => EtatUtilisateur::ATTENTE
];

$routeur = (new Routeur())->init();


$routeur->traiter($canAccessWithUri? $_SERVER["REQUEST_URI"] : $_SERVER["QUERY_STRING"], $_SERVER["REQUEST_METHOD"], $canAccessWithUri);