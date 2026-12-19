<?php

namespace WebApp\Services;

use DateTime;
use Exception;
use Random\RandomException;
use WebApp\Attributes\component\Service;
use WebApp\Attributes\Inject;
use WebApp\Exceptions\ArchiveException;
use WebApp\Exceptions\CandidatureException;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\DoubleInscriptionException;
use WebApp\Exceptions\SuspensionException;
use WebApp\Lib\MotDePasse;
use WebApp\Lib\UuidGenerator;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\CandidatureFormDto;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\CandidatureRepository;
use WebApp\Modele\Repository\config\CandidatureQueryConfig;
use WebApp\Modele\Repository\utilisateur\AlumniRepository;
use WebApp\Services\base\MailerServiceInterface;
use WebApp\Validator\FormValidator;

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
    ) {}

    public function getConfig() : CandidatureQueryConfig {
        return $this->repository->getConfig();
    }

    /**
     * @throws CandidatureException|RandomException
     * @throws SuspensionException|ArchiveException
     * @throws DataNotFoundException
     * @throws DoubleInscriptionException
     * @throws Exception
     */
    public function traiterValidationCandidature(CandidatureFormDto $dto): CandidatureDTO
    {
        $this->validerDonneesCandidature($dto);

        $candidature = $this->creerCandidature($dto);

        $this->repository->findIfAlreadyExist($candidature);

        $this->verifierDoublon($candidature);

        return $candidature;
    }

    /**
     * @throws Exception
     */
    public function envoyerMailEtSauvegarder(CandidatureDTO $candidature): void
    {
        $similaires = $this->repository->findCandidaturesSimilairesOuvertes($candidature);

        if (!$this->repository->save($candidature)) {
            throw new Exception("Erreur lors de la sauvegarde de la candidature.");
        }

        if (!empty($similaires)) {
            $ids = [];
            foreach ($similaires as $similaire) {
                if ($similaire->id !== null) {
                    $ids[] = $similaire->id;
                }
            }
            $this->repository->marquerEnDoublon($ids);
        }

        $this->envoyerMailCandidature($candidature);
        MailerService::sendVerificationEmail($candidature);
    }

    public function envoyerMailCandidature(CandidatureDTO $candidature): void
    {
        $this->mailer->envoyerMailSuivieCandidature(
            $candidature,
            $this->parcoursService->getParcoursById($candidature->nomparcours)?->nomDepartement ?? "Inconnu"
        );
    }

    /**
     * @throws DataNotFoundException
     */
    public function fusionnerDoublon(int $idCandidature): void
    {
        /** @var CandidatureDTO $candidature */
        $candidature = $this->repository->findByPrimaryKey($idCandidature);
        $existant = $this->trouverProfilExistant($candidature);

        if ($existant === null || empty($existant['id'])) {
            throw new DataNotFoundException("Aucun profil Alumni existant ne correspond à cette candidature pour la fusion. Validez d'abord l'un des dossiers pour créer le compte initial.");
        }

        $idAlumni = (string)$existant['id'];
        $annee = $candidature->anneeObtention->format('Y');

        if (!empty($candidature->nomparcours)) {
            $alumniParcours = new AlumniParcours($idAlumni, $candidature->nomparcours, $annee);
            $this->alumniParcoursRepository->saveOrUpdate($alumniParcours);
        }

        $numEtudiant = ($candidature->numEtudiant !== null && $candidature->numEtudiant !== '')
            ? (int)$candidature->numEtudiant
            : null;

        // On n'enregistre l'email de la candidature en email secondaire que s'il est différent de l'email principal
        $emailSecondaire = strcasecmp((string)$existant['email'], $candidature->email) !== 0
            ? $candidature->email
            : null;

        $this->alumniRepository->completerProfilDepuisFusion($idAlumni, $emailSecondaire, $numEtudiant);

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


    public function verifierDoublon(CandidatureDTO $candidature): void
    {
        // L'email appartient déjà à un compte utilisateur -> blocage immédiat
        if ($this->alumniRepository->emailExiste($candidature->email)) {
            throw new DoubleInscriptionException("Un compte existe déjà avec l'adresse email « {$candidature->email} ». Veuillez utiliser la récupération de compte.");
        }

        // Un compte Alumni existant porte le même nom+prénom ou n° étudiant
        $existant = $this->trouverProfilExistant($candidature);
        if ($existant !== null) {
            $etat = $existant["etatu"];

            match ($etat) {
                EtatUtilisateur::SUSPENDU->value => throw new SuspensionException("Votre compte est suspendu, vous ne pouvez pas créer de candidature."),
                EtatUtilisateur::ARCHIVE->value => throw new ArchiveException("Votre compte est archivé, veuillez faire une demande de récupération de compte."),
                default => null
            };

            $candidature->setEtat(EtatCandidature::Doublon);
            return;
        }

        // Une autre candidature en attente/doublon porte le même email, nom+prénom ou n° étudiant
        $autresCandidatures = $this->repository->findCandidaturesSimilairesOuvertes($candidature);
        if (!empty($autresCandidatures)) {
            $candidature->setEtat(EtatCandidature::Doublon);
        }
    }

    public function trouverProfilExistant(CandidatureDTO $candidature): ?array
    {
        $numEtudiant = ($candidature->numEtudiant !== null && $candidature->numEtudiant !== '')
            ? (int)$candidature->numEtudiant
            : null;

        return $this->alumniRepository->findDoublonExistant(
            $candidature->nomCandidat,
            $candidature->prenomCandidat,
            $candidature->email,
            $numEtudiant
        );
    }

    /**
     * @param CandidatureDTO[] $candidatures
     * @return array<int, array<string, mixed>>
     */
    public function getInfosConflitsPourPage(array $candidatures): array
    {
        $conflits = [];

        foreach ($candidatures as $candidature) {
            if ($candidature->id === null || $candidature->getEtat() !== EtatCandidature::Doublon) {
                continue;
            }

            $alumniExistant = $this->trouverProfilExistant($candidature);
            if ($alumniExistant !== null) {
                $alumniExistant['parcours'] = $this->alumniRepository->findParcoursDetailsByAlumni((string)$alumniExistant['id']);
            }

            $autresCandidatures = $this->repository->findCandidaturesSimilairesOuvertes($candidature);
            $memeEmailQueCompte = $alumniExistant !== null
                && strcasecmp((string)$alumniExistant['email'], $candidature->email) === 0;

            $conflits[$candidature->id] = [
                'alumniExistant' => $alumniExistant,
                'autresCandidatures' => $autresCandidatures,
                'memeEmailQueCompte' => $memeEmailQueCompte,
            ];
        }

        return $conflits;
    }

    /**
     * @throws DoubleInscriptionException
     * @throws Exception
     */
    public function gererDemande(int|string $idCandidature, EtatCandidature $etat): void
    {
        /** @var CandidatureDTO $candidature */
        $candidature = $this->repository->findByPrimaryKey($idCandidature);

        if ($etat === EtatCandidature::ACCEPTE) {
            if ($this->alumniRepository->emailExiste($candidature->email)) {
                throw new DoubleInscriptionException(
                    "Impossible de valider le dossier de {$candidature->prenomCandidat} {$candidature->nomCandidat} : un compte existe déjà avec l'adresse email « {$candidature->email} »."
                );
            }

            $motDePasseTemporaire = MotDePasse::genererMDPaleatoire();
            $nouvelAlumni = $this->gererCreationAlumni($candidature, $motDePasseTemporaire);

            if (!empty($candidature->nomparcours)) {
                $alumniParcours = new AlumniParcours(
                    $nouvelAlumni->id,
                    $candidature->nomparcours,
                    $candidature->anneeObtention->format('Y')
                );
                $this->alumniParcoursRepository->saveOrUpdate($alumniParcours);
            }

            $this->mailer->envoyerMailInvitationAlumni(
                $candidature->email,
                $candidature->prenomCandidat,
                $motDePasseTemporaire
            );
        }

        $candidature->setEtat($etat);
        $candidature->setDateCloturation(new DateTime('today'));
        $this->repository->update($candidature);

        if ($etat === EtatCandidature::ACCEPTE) {
            $autres = $this->repository->findCandidaturesSimilairesOuvertes($candidature);
            if (!empty($autres)) {
                $ids = [];
                foreach ($autres as $autres) {
                    if ($autres->id !== null) {
                        $ids[] = $autres->id;
                    }
                }
                $this->repository->marquerEnDoublon($ids);
            }
        }
    }

	/**
	 * @throws DoubleInscriptionException
	 */
	public function creerFicheDistincte(int $idCandidature): void
    {
        $this->gererDemande($idCandidature, EtatCandidature::ACCEPTE);
    }

    public function gererDemandeGroupe(array $ids, EtatCandidature $etat): void
    {
        $erreurs = [];

        foreach ($ids as $id) {
            try {
                /** @var CandidatureDTO $candidature */
                $candidature = $this->repository->findByPrimaryKey($id);
                $etatActuel = $candidature->getEtat();

                if ($etat === EtatCandidature::ACCEPTE && $etatActuel === EtatCandidature::Doublon) {
                    $erreurs[] = "Le dossier #{$candidature->id} ({$candidature->prenomCandidat} {$candidature->nomCandidat}) est en doublon et doit être examiné manuellement.";
                    continue;
                }

                if ($etatActuel === EtatCandidature::ATTENTE || $etatActuel === EtatCandidature::Doublon) {
                    $this->gererDemande($id, $etat);
                }
            } catch (DoubleInscriptionException $e) {
                $erreurs[] = $e->getMessage();
            }
        }

        if (!empty($erreurs)) {
            throw new DoubleInscriptionException(implode("\n", $erreurs));
        }
    }

	/**
	 * @throws DoubleInscriptionException
	 */
	public function gererCreationAlumni(CandidatureDTO $candidature, ?string $motDePasseClair = null): Alumni
    {
        if ($this->alumniRepository->emailExiste($candidature->email)) {
            throw new DoubleInscriptionException(
                "Impossible de créer le compte : l'adresse email « {$candidature->email} » est déjà utilisée par un autre utilisateur."
            );
        }

        $role = Role::Alumni;
        $motDePasseClair ??= MotDePasse::genererMDPaleatoire();
        $numEtudiant = $candidature->numEtudiant !== null ? (int)$candidature->numEtudiant : null;

        /** @var Alumni $alumni */
        $alumni = new BuilderAlumni()
            ->setNom($candidature->nomCandidat)
            ->setPrenom($candidature->prenomCandidat)
            ->setEmail($candidature->email)
            ->setMotdepasse(MotDePasse::genereMDP($motDePasseClair))
            ->setRole($role)
            ->setEtatUtilisateur(EtatUtilisateur::INVITE)
            ->setEstVerifie($candidature->isEstVerifie())
            ->setNumEtudiant($numEtudiant)
            ->setDateNaissance($candidature->dateNaissance)
            ->build();

        $this->alumniRepository->save($alumni);

        return $alumni;
    }

    /**
     * @throws RandomException
     */
    private function creerCandidature(CandidatureFormDto $data): CandidatureDTO
    {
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
            diplome: $data->diplome,
            nomparcours: $data->parcours,
            nonce: VerificationEmail::createNonce(),
            est_verifie: false,
            injector: $this->parcoursService->getRepository()
        );
    }

    /**
     * @throws Exception
     */
    public function suivre(string $token): CandidatureDTO
    {
        return $this->repository->findByTokenAccess($token);
    }

    public function verifierMail(string $nonce): Entity
    {
        if (empty($nonce)) {
            throw new Exception();
        }
        $candidature = $this->repository->findByNonce($nonce);
        if ($candidature === null) {
            throw new Exception();
        }
        $candidature->setEstVerifie(true);
        $candidature->setNonce(null);
        $this->repository->update($candidature);

        return $candidature;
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

        if (!empty($erreurs)) {
            throw new CandidatureException($erreurs);
        }
    }


}