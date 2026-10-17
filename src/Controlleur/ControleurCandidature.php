<?php

namespace WebApp\Controlleur;

use DateTime;
use Exception;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\CandidatureDTO;
use WebApp\Modele\DataObject\Parcours;
use WebApp\Modele\Repository\CandidatureRepository;
use WebApp\Modele\Repository\UtilisateurRepository;
use WebApp\Services\UrlService;

class ControleurCandidature extends ControleurGenerique
{
    protected static function getLayout(): string
    {
        return 'layout.php';
    }

    private static function getDiplomesParDepartement(): array
    {
        return [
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
    }

    private static function getParcoursParDiplome(): array
    {
        return [
            'but_info' => [
                'racdv' => "Réalisation d'applications : conception, développement, validation",
                'agsor' => "Administration, gestion et sécurisation des réseaux",
                'ismsi' => "Intégration de systèmes et management de la SI"
            ],
            'but_gea' => [
                'gc2f' => "Gestion comptable, fiscale et financière",
                'gema' => "Gestion, entrepreneuriat et management d'activité",
                'gprh' => "Gestion et pilotage des ressources humaines"
            ],
            'but_tc' => [
                'mdeb' => "Marketing digital, e-business et entrepreneuriat",
                'biav' => "Business international : achat et vente",
                'bdmrc' => "Business développement et relation client"
            ]
        ];
    }

    public static function afficherFormulaire(array $erreurs = [], array $anciennesValeurs = []): void
    {
        static::afficherVue('candidature/candidature.php', [
            'titre' => 'Candidature Spontanée',
            'listeDiplomesJson' => json_encode(self::getDiplomesParDepartement()),
            'listeParcoursJson' => json_encode(self::getParcoursParDiplome()),
            'erreurs' => $erreurs,
            'anciennesValeurs' => $anciennesValeurs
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
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $dateNaissance = trim($_POST['dateNaissance'] ?? '');
        $numEtudiant = trim($_POST['numEtudiant'] ?? '');
        $departement = trim($_POST['departement'] ?? '');
        $diplome = trim($_POST['diplome'] ?? '');
        $parcoursChoisi = trim($_POST['parcours'] ?? '');
        $anneeObtention = trim($_POST['anneeObtention'] ?? '');

        $anciennesValeurs = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'dateNaissance' => $dateNaissance,
            'numEtudiant' => $numEtudiant,
            'departement' => $departement,
            'diplome' => $diplome,
            'parcours' => $parcoursChoisi,
            'anneeObtention' => $anneeObtention
        ];

        $erreurs = self::validerDonneesCandidature($anciennesValeurs);

        if (!empty($erreurs)) {
            self::afficherFormulaire($erreurs, $anciennesValeurs);
            return;
        }

        try {
            UtilisateurRepository::findUtilisateurByEmail($email);
            header("Location: " . UrlService::generateUrl("authentification", "recuperation"));
            exit();
        } catch (Exception $e) {
        }

        try {
            $tokenAccess = UuidGenerator::guidv4();
            $parcoursObj = !empty($parcoursChoisi) ? new Parcours($parcoursChoisi, $departement) : null;
            $numEtudiantValide = !empty($numEtudiant) ? $numEtudiant : null;
            $dateDepot = date("Y-m-d");

            $candidature = new CandidatureDTO(
                $nom,
                $prenom,
                $email,
                $dateNaissance,
                $numEtudiantValide,
                $anneeObtention,
                $dateDepot,
                null,
                $tokenAccess,
                $diplome,
                parcours: $parcoursObj
            );

            CandidatureRepository::sauvegarder($candidature);
            self::afficherVue('candidature/confirmationCandidature.php', [
                "titre" => "Candidature envoyée",
                "candidature" => CandidatureRepository::findByTokenAccess($tokenAccess)
            ]);
        } catch (Exception $e) {
            $erreurs['global'] = "Une erreur interne est survenue lors de l'enregistrement de votre candidature.";
            self::afficherFormulaire($erreurs, $anciennesValeurs);
        }
    }

    private static function validerDonneesCandidature(array $donnees): array
    {
        $erreurs = [];
        $regexNomPrenom = '/^\p{L}+(?:[ \'-]\p{L}+)*$/u';

        if (empty($donnees['nom'])) {
            $erreurs['nom'] = "Le nom est obligatoire.";
        } elseif (mb_strlen($donnees['nom']) > 50 || !preg_match($regexNomPrenom, $donnees['nom'])) {
            $erreurs['nom'] = "Le nom ne doit contenir que des lettres et des tirets simples (sans chiffres ni caractères spéciaux).";
        }

        if (empty($donnees['prenom'])) {
            $erreurs['prenom'] = "Le prénom est obligatoire.";
        } elseif (mb_strlen($donnees['prenom']) > 50 || !preg_match($regexNomPrenom, $donnees['prenom'])) {
            $erreurs['prenom'] = "Le prénom ne doit contenir que des lettres et des tirets simples (sans chiffres ni caractères spéciaux).";
        }

        if (empty($donnees['email'])) {
            $erreurs['email'] = "L'adresse email est obligatoire.";
        } elseif (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "Le format de l'adresse email est invalide.";
        }

        if (empty($donnees['dateNaissance'])) {
            $erreurs['dateNaissance'] = "La date de naissance est obligatoire.";
        } else {
            $dateObj = DateTime::createFromFormat('Y-m-d', $donnees['dateNaissance']);
            $aujourdhui = new DateTime('today');
            $dateMin = (new DateTime('today'))->modify('-100 years');

            if (!$dateObj || $dateObj->format('Y-m-d') !== $donnees['dateNaissance']) {
                $erreurs['dateNaissance'] = "La date de naissance n'est pas une date valide.";
            } elseif ($dateObj < $dateMin || $dateObj > $aujourdhui) {
                $erreurs['dateNaissance'] = "La date de naissance doit être comprise entre " . $dateMin->format('d/m/Y') . " et aujourd'hui.";
            }
        }

        if (!empty($donnees['numEtudiant']) && !preg_match('/^\d{8}$/', $donnees['numEtudiant'])) {
            $erreurs['numEtudiant'] = "Le numéro étudiant doit contenir exactement 8 chiffres.";
        }

        $diplomesRef = self::getDiplomesParDepartement();
        $parcoursRef = self::getParcoursParDiplome();

        if (empty($donnees['departement']) || !isset($diplomesRef[$donnees['departement']])) {
            $erreurs['departement'] = "Veuillez sélectionner un département valide dans la liste.";
        } else {
            $dep = $donnees['departement'];
            if (empty($donnees['diplome']) || !isset($diplomesRef[$dep][$donnees['diplome']])) {
                $erreurs['diplome'] = "Veuillez sélectionner un diplôme valide rattaché à ce département.";
            } else {
                $dip = $donnees['diplome'];
                if (!empty($parcoursRef[$dip])) {
                    if (empty($donnees['parcours']) || !isset($parcoursRef[$dip][$donnees['parcours']])) {
                        $erreurs['parcours'] = "Veuillez sélectionner un parcours valide pour ce diplôme.";
                    }
                }
            }
        }

        $anneeActuelle = (int)date('Y');
        $anneeSaisie = filter_var($donnees['anneeObtention'], FILTER_VALIDATE_INT);
        if ($anneeSaisie === false || $anneeSaisie < 1968 || $anneeSaisie > $anneeActuelle) {
            $erreurs['anneeObtention'] = "L'année d'obtention doit être comprise entre 1968 et {$anneeActuelle}.";
        }

        return $erreurs;
    }
}