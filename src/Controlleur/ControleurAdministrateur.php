<?php

namespace WebApp\Controlleur;
class ControleurAdministrateur extends Controleur
{
    protected function getLayout(): string
    {
        return 'layout.php';
    }

    public function afficherCompteUtilisateur(): void
    {
        self::afficherVue('Administrateur/affichageCompteUtilisateur.php',[
            'titre' => 'Compte d\'utilisateur',
        ]);
        /*"titre" => "Candidature envoyée",
                "candidature" => $candidature*/
    }

    public function gestionUtilisateur(): void
    {
        self::afficherVue('Administrateur/gestionUtilisateur.php',[
            'titre' => 'Liste des utilisateurs'
        ]);
    }
}