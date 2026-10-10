<?php

namespace WebApp\Controlleur;

class ControleurCandidature extends ControleurGenerique
{

    protected static function getLayout(): string
    {
        return 'layout.php';
    }

    public static function afficherFormulaire(): void
    {
        static::afficherVue('candidature.php', [
            'titre' => 'Candidature Spontanée'
        ]);
    }

    public static function afficherConfirmation(): void
    {
        static::afficherVue('confirmationCandidature.php',
            ['titre' => 'Candidature en attente']);
    }

    public static function traiterCandidature(): void
    {
        //TODO traitement sql a faire
        // Pour l'instant c'est redirigé directement vers la page de confirmation
        header('Location: controleurFrontal.php?action=afficherConfirmation&controleur=candidature');
        exit();
    }
}