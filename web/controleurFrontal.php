<?php
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

// Initialisation de l'autoloader
$chargeurDeClasse = new \WebApp\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();

// Le namespace "WebApp" correspond au dossier "src"
$chargeurDeClasse->addNamespace('WebApp', __DIR__ . '/../src');

use WebApp\Controlleur\ControleurCandidature;

$controleur = $_GET['controleur'] ?? 'candidature';
$action = $_GET['action'] ?? 'afficherFormulaire';

if ($controleur === 'candidature') {
    if ($action === 'afficherFormulaire') {
        ControleurCandidature::afficherFormulaire();
    } elseif ($action === 'afficherConfirmation') {
        ControleurCandidature::afficherConfirmation();
    } elseif ($action === 'traiterCandidature') {
        ControleurCandidature::traiterCandidature();
    }
}
elseif ($controleur === 'administrateur'){
    if ($action === 'gestionUtilisateur') {
        ControleurCandidature::gestionUtilisateur();
    }elseif ($action === 'afficherCompteUtilisateur') {
        ControleurCandidature::afficherCompteUtilisateur();
    }
}