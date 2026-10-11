<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
// Initialisation de l'autoloader
$chargeurDeClasse = new \WebApp\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
$chargeurDeClasse->addNamespace('WebApp', __DIR__ . '/../src');



session_start();
use WebApp\Modele\DataObject\Role;
use WebApp\Securite\Routeur;
use WebApp\Controlleur\ControleurCandidature;


$_SESSION['utilisateur'] = [
    'roles' => array(Role::USER)
];

$routeur = new Routeur();
$routeur->get("/web/controleurFrontal.php", array(ControleurCandidature::class, 'afficherFormulaire'), array(Role::USER));
$routeur->post("/web/controleurFrontal.php", [ControleurCandidature::class, 'traiterCandidature'], [Role::Departement]);
$routeur->traiter($_SERVER["REQUEST_URI"], $_SERVER["REQUEST_METHOD"]);