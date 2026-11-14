<?php

namespace WebApp\Services;

use DateTime;
use Exception;
use Random\RandomException;
use WebApp\Attributes\component\Service;
use WebApp\Attributes\Inject;
use WebApp\Exceptions\ArchiveException;
use WebApp\Exceptions\CandidatureException;
use WebApp\Exceptions\DoubleInscriptionException;
use WebApp\Exceptions\SuspensionException;
use WebApp\Lib\UuidGenerator;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\Repository\CandidatureRepository;
use WebApp\Modele\Repository\utilisateur\AlumniRepository;
use WebApp\Services\base\MailerServiceInterface;

#[Service]
class CandidatureService
{

    public function __construct(
        private CandidatureRepository $repository,
        private AlumniRepository $alumniRepository,
        #[Inject(MailerService::class)] private MailerServiceInterface $mailer,
        private ParcoursService $parcoursService
    ){}


    /**
     * @throws \DateMalformedStringException
     * @throws CandidatureException|RandomException
     * @throws SuspensionException|ArchiveException
     * @throws DoubleInscriptionException
     * @throws Exception
     */
    public function verifier(array $data) : CandidatureDTO {

        $this->validerDonneesCandidature($data);

        $candidature = $this->creerCandidature($data);

        $this->verifierDoublon($candidature);

        return $candidature;
    }


    /**
     * @throws Exception
     */
    public function envoyerMailEtSauvegarder(CandidatureDTO $candidature) : void {
        if(!$this->repository->save($candidature)) throw new Exception();
        $this->envoyerMailCandidature($candidature);
        VerificationEmail::sendVerificationEmail($candidature);
    }


    /**
     * @throws DoubleInscriptionException
     * @throws SuspensionException
     * @throws ArchiveException
     */
    public function verifierDoublon(CandidatureDTO $candidature): void {
        $existant = $this->alumniRepository
            ->findByNomPrenomDateNaissance(
                $candidature->nomCandidat,
                $candidature->prenomCandidat,
                $candidature->dateNaissance->format("Y-m-d")
            );

        if ($existant === null) {
            return;
        }

        $etat = $existant["etatu"];

        match ($etat) {
            EtatUtilisateur::SUSPENDU->value => throw new SuspensionException("Votre compte est suspendu, vous ne pouvez pas créer de candidature"),
            EtatUtilisateur::ARCHIVE->value => throw new ArchiveException("Votre compte est archivé, veuillez à faire une demande de récupération de compte"),
            default=> null
        };

        if (strcasecmp($existant["email"], $candidature->email) === 0) {
            throw new DoubleInscriptionException("Un compte existe déjà avec cet email. Veuillez utiliser la récupération de compte.");
        }

        $candidature->setEtat(EtatCandidature::Doublon);
    }

    public function envoyerMailCandidature(CandidatureDTO $candidature) : void {
        $this->mailer->envoyerMailSuivieCandidature($candidature , $candidature->getParcours()->nomDepartement);
    }

    public function envoyerMailRecuperation(CandidatureDTO $candidature) : void {

    }

    /**
     * @throws RandomException
     */
    private function creerCandidature(array $data) : CandidatureDTO {
        $tokenAccess = UuidGenerator::guidv4();
        $parcours = $_POST['parcours'];
        $diplome = $_POST['diplome'];
        $dateDepot = date("Y-m-d");
        $numetudiant = isset($data["numetudiant"]) ? (int) $data["numetudiant"] : null;

        return new CandidatureDTO(
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['dateNaissance'],
            $numetudiant,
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
    public function suivre(string $token) : CandidatureDTO {
        return $this->repository->findByTokenAccess($token);
    }


    /**
     * @throws \DateMalformedStringException
     * @throws CandidatureException
     */
    private  function validerDonneesCandidature(array $donnees): void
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

        $diplomesRef = $this->parcoursService->getDiplomesParDepartement();
        $parcoursRef = $this->parcoursService->getParcoursParDiplome();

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
}