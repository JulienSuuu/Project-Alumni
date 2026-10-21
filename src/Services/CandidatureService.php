<?php

namespace WebApp\Services;

use DateTime;
use Random\RandomException;
use WebApp\Exceptions\CandidatureException;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\CandidatureDTO;
use WebApp\Modele\Repository\CandidatureRepository;

class CandidatureService
{
    private static ?CandidatureService $instance = null;
    private CandidatureRepository $repository;


    private function __construct(){
        $this->repository = new CandidatureRepository();
    }


    /**
     * @throws \DateMalformedStringException
     * @throws CandidatureException|RandomException
     */
    public static function verifier(array $data) : CandidatureDTO {
        CandidatureService::validerDonneesCandidature($data);

        $candidature = self::creerCandidature($data);

        self::getInstance()->repository->save($candidature);

        self::envoyerMailCandidature($candidature);

        return $candidature;
    }

    public static function envoyerMailCandidature(CandidatureDTO $candidature) : void {
        MailService::envoyerMailSuivieCandidature($candidature , $candidature->getParcours()->nomDepartement);
    }

    /**
     * @throws RandomException
     */
    private static function creerCandidature(array $data) : CandidatureDTO {
        $tokenAccess = UuidGenerator::guidv4();
        $parcours = $_POST['parcours'];
        $diplome = $_POST['diplome'];
        $dateDepot = date("Y-m-d");

        return new CandidatureDTO(
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['dateNaissance'],
            $data['numEtudiant'],
            $data['anneeObtention'],
            $dateDepot,
            null,
            $tokenAccess,
            $diplome,
            nomparcours: $parcours
        );
    }


    /**
     * @throws \Exception
     */
    public static function suivre(string $token) : CandidatureDTO {
        return self::getInstance()->repository->findByTokenAccess($token);
    }

    /**
     * @throws \DateMalformedStringException
     * @throws CandidatureException
     */
    private static function validerDonneesCandidature(array $donnees): void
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

        if(!empty($erreurs)){
            throw new CandidatureException($erreurs);
        }
    }



    private static function getInstance() : CandidatureService {
        if(is_null(self::$instance)){
            self::$instance = new CandidatureService();
        }
        return self::$instance;
    }


    public static function getDiplomesParDepartement(): array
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

    public static function getParcoursParDiplome(): array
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

}