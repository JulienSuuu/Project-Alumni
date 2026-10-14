<?php
namespace WebApp\Controlleur;

class ControleurAuthentification extends ControleurGenerique
{
    protected static function getLayout(): string
    {
        return 'layout.php';
    }

    public static function afficherFormulaire(): void
    {
        static::afficherVue('connexion/connexion.php', [
            'titre' => 'Connexion - Alumni IUT'
        ]);
    }
}