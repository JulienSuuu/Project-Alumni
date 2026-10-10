<?php
namespace WebApp\Controlleur;

class ControleurCandidature extends ControleurGenerique {
    public static function afficherFormulaire() {
        static::afficherVue('candidature.php', [
            'titre' => 'Candidature Spontanée'
        ]);
    }
}