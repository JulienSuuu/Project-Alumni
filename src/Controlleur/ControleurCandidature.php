<?php

namespace WebApp\Controlleur;

use DateTime;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\CandidatureDTO;
use WebApp\Modele\DataObject\Parcours;
use WebApp\Modele\Repository\CandidatureRepository;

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

    public static function envoyerCandidature(): void
    {
        try {
            $surname = $_POST['nom'];
            $name = $_POST['prenom'];
            $email = $_POST['email'];
            $dateNaissance = $_POST['dateNaissance'];
            $numEtudiant = $_POST['numEtudiant'];
            $anneeObtention = $_POST['anneeObtention'];
            $tokenAccess = UuidGenerator::guidv4();
            $parcours = new Parcours($_POST['parcours'], $_POST["departement"]);
            $diplome = $_POST['diplome'];
            $dateDepot = date("Y-m-d");

            $candidature = new CandidatureDTO(
                $surname,
                $name,
                $email,
                $dateNaissance,
                $numEtudiant,
                $anneeObtention,
                $dateDepot,
                null,
                $tokenAccess,
                $diplome,
                parcours: $parcours
            );

          CandidatureRepository::sauvegarder($candidature);


            //TODO envoyer le mail avec le tokenAccess l'url est la suivante :
            //   __DIR__./index.php?controlleur=candidature&action=suivie&token=$candidature->tokenAccess

            self::afficherVue('candidature/confirmationCandidature.php', ["candidature" => CandidatureRepository::findByTokenAccess($tokenAccess)]);
        }catch (\Exception $e){
            http_response_code(500);
            echo $e->getMessage();
        }
    }
}