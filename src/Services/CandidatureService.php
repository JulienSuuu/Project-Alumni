<?php

namespace WebApp\Services;

use DateTime;
use Exception;
use Random\RandomException;
use WebApp\Attributes\component\Hydrator;
use WebApp\Attributes\component\Service;
use WebApp\Attributes\Inject;
use WebApp\Exceptions\ArchiveException;
use WebApp\Exceptions\CandidatureException;
use WebApp\Exceptions\DoubleInscriptionException;
use WebApp\Exceptions\SuspensionException;
use WebApp\Lib\MotDePasse;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\CandidatureFormDto;
use WebApp\Modele\Repository\CandidatureRepository;
use WebApp\Modele\Repository\utilisateur\AlumniRepository;
use WebApp\Services\base\MailerServiceInterface;
use WebApp\Validator\FormValidator;
use WebApp\Validator\Hydrator\FormHydrator;
use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Exceptions\DataNotFoundException;

#[Service]
class CandidatureService
{

    public function __construct(
        private CandidatureRepository $repository,
        private AlumniRepository $alumniRepository,
        private AlumniParcoursRepository $alumniParcoursRepository,
        #[Inject(MailerService::class)] private MailerServiceInterface $mailer,
        private ParcoursService $parcoursService,
        private FormValidator $validator

    ){}


    /**
     * @throws CandidatureException|RandomException
     * @throws SuspensionException|ArchiveException
     * @throws DoubleInscriptionException
     * @throws Exception
     */
    public function traiterValidationCandidature(CandidatureFormDto $dto) : CandidatureDTO {

        $this->validerDonneesCandidature($dto);

        $candidature = $this->creerCandidature($dto);

        $this->repository->findIfAlreadyExist($candidature);

        $this->verifierDoublon($candidature);

        return $candidature;
    }


    /**
     * @throws Exception
     */
    public function envoyerMailEtSauvegarder(CandidatureDTO $candidature) : void {
        if(!$this->repository->save($candidature)) throw new Exception();
        $this->envoyerMailCandidature($candidature);
        MailerService::sendVerificationEmail($candidature);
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
        $this->mailer->envoyerMailSuivieCandidature($candidature , $this->parcoursService->getParcoursById($candidature->nomparcours)?->nomDepartement ?? "Inconnu");
    }

    public function envoyerMailRecuperation(CandidatureDTO $candidature) : void {

    }

	//Permet de gerer l'état d'une candidature
	public function gererDemande(int|string $idCandidature, EtatCandidature $etat) : void {
		$candidature = $this->repository->findByPrimaryKey($idCandidature);
		$candidature->setEtat($etat);
		$this->repository->update($candidature);
	}

	//Permet de gérer l'état de plusieurs candidatures en même temps
	public function gererDemandeGroupe(array $ids, EtatCandidature $etat) : void {
		foreach ($ids as $id) {
    		$this->gererDemande($id, $etat);
		}
	}

	public function gererCreationAlumni(CandidatureDTO $candidature) : void {
		$role = Role::Alumni;
		$motDePasseClair = MotDePasse::genererMDPaleatoire();

		$alumni = (new BuilderAlumni())
			->setNom($candidature->nomCandidat)
			->setPrenom($candidature->prenomCandidat)
			->setEmail($candidature->email)
			->setMotDePasse(MotDePasse::genereMDP($motDePasseClair))
			->setRole($role)
			->setEtatUtilisateur(EtatUtilisateur::INVITE)
			->setEstVerifie($candidature->isEstVerifie())
			->setNumEtudiant($candidature->numEtudiant)
			->setDateNaissance($candidature->dateNaissance)
			->build();

		$this->alumniRepository->save($alumni);

		$this->mailer->sendCreateMail($alumni, $motDePasseClair);
	}

    /**
     * @throws RandomException
     */
    private function creerCandidature(CandidatureFormDto $data) : CandidatureDTO {
        $tokenAccess = UuidGenerator::guidv4();
        $dateDepot = date("Y-m-d");

        return new CandidatureDTO(
            $data->nom,
            $data->prenom,
            $data->email,
            $data->dateNaissance,
            $data->numEtudiant,
            $data->anneeObtention,
            $dateDepot,
            null,
            $tokenAccess,
            diplome : $data->diplome,
            nomparcours: $data->parcours,
            nonce: VerificationEmail::createNonce(),
            est_verifie: false,
        );
    }

    /**
     * @throws \Exception
     */
    public function suivre(string $token) : CandidatureDTO {
        return $this->repository->findByTokenAccess($token);
    }

    /**
     * @throws Exception
     */
    public function verifierMail(string $nonce) : Entity {
        if(empty($nonce)) throw new Exception();
        $candidature = $this->repository->findByNonce($nonce);
        $candidature->setEstVerifie(true);
        $candidature->setNonce(null);
        $this->repository->update($candidature);
        return $candidature;
    }
    public function trouverProfilExistant(CandidatureDTO $candidature): ?array
    {
        return $this->alumniRepository->findByNomPrenomDateNaissance(
            $candidature->nomCandidat,
            $candidature->prenomCandidat,
            $candidature->dateNaissance->format("Y-m-d")
        );
    }

    /**
     * @throws DataNotFoundException
     * @throws Exception
     */
    public function fusionnerDoublon(int $idCandidature): void
    {
        /** @var CandidatureDTO $candidature */
        $candidature = $this->repository->findByPrimaryKey($idCandidature);
        $existant = $this->trouverProfilExistant($candidature);

        if ($existant === null || empty($existant['id'])) {
            throw new DataNotFoundException("Aucun profil Alumni existant ne correspond à cette candidature pour la fusion.");
        }

        $idAlumni = (string)$existant['id'];
        $annee = $candidature->anneeObtention->format('Y');

        if (!empty($candidature->nomparcours)) {
            $alumniParcours = new AlumniParcours($idAlumni, $candidature->nomparcours, $annee);
            $this->alumniParcoursRepository->saveOrUpdate($alumniParcours);
        }

        $numEtudiant = $candidature->numEtudiant !== null ? (int)$candidature->numEtudiant : null;
        $this->alumniRepository->completerProfilDepuisFusion($idAlumni, $candidature->email, $numEtudiant);

        $candidature->setEtat(EtatCandidature::ACCEPTE);
        $candidature->setDateCloturation(new DateTime('today'));
        $this->repository->update($candidature);

        $this->mailer->envoyerMailFusionDoublon(
            $candidature->email,
            $candidature->prenomCandidat,
            (string)$candidature->diplome,
            (string)$candidature->nomparcours
        );
    }

    /**
     * @throws RandomException
     * @throws Exception
     */
    public function creerFicheDistincte(int $idCandidature): void
    {
        /** @var CandidatureDTO $candidature */
        $candidature = $this->repository->findByPrimaryKey($idCandidature);

        $motDePasseTemporaire = "Alumni" . random_int(1000, 9999) . "!aA";
        $motDePasseHache = MotDePasse::genereMDP($motDePasseTemporaire);
        $idNouvelAlumni = UuidGenerator::guidv4();
        $numEtudiant = $candidature->numEtudiant !== null ? (int)$candidature->numEtudiant : null;

        /** @var \WebApp\Modele\DataObject\entity\utilisateur\Alumni $nouvelAlumni */
        $nouvelAlumni = (new BuilderAlumni())
            ->setId($idNouvelAlumni)
            ->setNom($candidature->nomCandidat)
            ->setPrenom($candidature->prenomCandidat)
            ->setEmail($candidature->email)
            ->setMotdepasse($motDePasseHache)
            ->setRole(Role::Alumni)
            ->setEtatUtilisateur(EtatUtilisateur::INVITE)
            ->setTelephone(null)
            ->setPhotoprofil(null)
            ->setNumEtudiant($numEtudiant)
            ->setDateNaissance($candidature->dateNaissance)
            ->setLienLinkedin(null)
            ->setStatutActuel(null)
            ->setNomUsage(null)
            ->setEmailSecondaire(null)
            ->build();

        $this->alumniRepository->save($nouvelAlumni);

        if (!empty($candidature->nomparcours)) {
            $alumniParcours = new AlumniParcours(
                $idNouvelAlumni,
                $candidature->nomparcours,
                $candidature->anneeObtention->format('Y')
            );
            $this->alumniParcoursRepository->saveOrUpdate($alumniParcours);
        }

        $candidature->setEtat(EtatCandidature::ACCEPTE);
        $candidature->setDateCloturation(new DateTime('today'));
        $this->repository->update($candidature);

        $this->mailer->envoyerMailInvitationAlumni(
            $candidature->email,
            $candidature->prenomCandidat,
            $motDePasseTemporaire
        );
    }


    /**
     * @throws CandidatureException
     */
    public function validerDonneesCandidature(CandidatureFormDto $data): void
    {
        $this->validator->validate($data);
        $erreurs = $this->validator->getErrors();

        $diplomesRef = $this->parcoursService->getDiplomesParDepartement();
        $parcoursRef = $this->parcoursService->getParcoursParDiplome();

        if (!empty($data->departement) && !isset($diplomesRef[$data->departement])) {
            $erreurs['departement'] = "Veuillez sélectionner un département valide dans la liste.";
        } elseif (!empty($data->departement) && !empty($data->diplome)) {
            if (!isset($diplomesRef[$data->departement][$data->diplome])) {
                $erreurs['diplome'] = "Veuillez sélectionner un diplôme valide rattaché à ce département.";
            } elseif (!empty($parcoursRef[$data->diplome]) && (empty($data->parcours) || !isset($parcoursRef[$data->diplome][$data->parcours]))) {
                $erreurs['parcours'] = "Veuillez sélectionner un parcours valide pour ce diplôme.";
            }
        }

        if(!empty($erreurs)){
            throw new CandidatureException($erreurs);
        }
    }
}