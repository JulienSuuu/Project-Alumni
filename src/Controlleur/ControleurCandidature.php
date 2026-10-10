<?php
namespace WebApp\Controlleur;

class ControleurCandidature {
    public static function afficherFormulaire() {
        $titre = "Candidature Spontanée";
        $cheminCorpsVue = "candidature.php";
        require __DIR__ . '/../vue/layout.php';
    }
}