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
        $listeDiplomesParDepartement = [
            'informatique' => [
                'but_info' => 'BUT Informatique'
            ],
            'gea' => [
                'but_gea' => 'BUT GEA'
            ],
            'tc' => [
                'but_tc' => 'BUT Tech de Co'
            ]
        ];

        $listeParcoursParDiplome = [
            'but_info' => [
                'racdv' => "Réalisation d'applications : conception, développement, validation",
                'agsor' => "Administration, gestion et sécurisation des réseaux",
                'ismsi' => "Intégration de systèmes et management de la SI"
            ],
            'but_gea' => [
                'gc2f' => "Gestion comptable, fiscale et financière",
                'gema' => "Gestion, entrepreneuriat et management d'activités",
                'gprh' => "Gestion et pilotage des ressources humaines"
            ],
            'but_tc' => [
                'mdeb' => "Marketing digital, e-business et entrepreneuriat",
                'biav' => "Business international : achat et vente",
                'bdmrc' => "Business développement et relation client"
            ]
        ];

        static::afficherVue('candidature/candidature.php', [
            'titre' => 'Candidature Spontanée',
            'listeDiplomesJson' => json_encode($listeDiplomesParDepartement),
            'listeParcoursJson' => json_encode($listeParcoursParDiplome)
        ]);
    }

    public static function afficherConfirmation(): void
    {
        static::afficherVue('candidature/confirmationCandidature.php', [
            'titre' => 'Candidature en attente'
        ]);
    }

    public static function traiterCandidature(): void
    {
        //TODO traitement sql a faire
        // Pour l'instant c'est redirigé directement vers la page de confirmation
        header('Location: controleurFrontal.php?action=afficherConfirmation&controleur=candidature');
        exit();
    }
}