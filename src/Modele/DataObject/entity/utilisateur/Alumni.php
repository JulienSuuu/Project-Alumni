<?php

namespace WebApp\Modele\DataObject\entity\utilisateur;

use DateTime;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;

class Alumni extends Utilisateur implements DepartementAwareInterface
{

    private ?int $numEtudiant;
    private ?string $lienLinkedin;
    private ?string $statutActuel;
    private ?bool $dispoMentorat;
    private ?bool $dispoTemoignage;
    private ?bool $dispoJury;
    private ?bool $dispoRecrutement;

    private DateTime $dateNaissance;
    private ?string $nomUsage;
    private ?string $emailSecondaire;
    private string $nonce;
    private bool $est_verifie;

    private ?AlumniParcoursInjectorInterface $injector;

    /**
     * @var AlumniParcours[]
     */
    private ?array $diplomes = null;


    public function __construct(BuilderAlumni $builder)
    {
        parent::__construct($builder);
        $this->numEtudiant = $builder->getNumEtudiant();
        $this->nomUsage = $builder->getNomUsage();
        $this->lienLinkedin = $builder->getLienLinkedin();
        $this->statutActuel = $builder->getStatutActuel();
        $this->dateNaissance = $builder->getDateNaissance();
        $this->dispoMentorat = $builder->isDispoMentorat();
        $this->dispoTemoignage = $builder->isDispoTemoignage();
        $this->dispoJury = $builder->isDispoJury();
        $this->dispoRecrutement = $builder->isDispoRecrutement();
        $this->emailSecondaire = $builder->getEmailSecondaire();

        $this->injector = $builder->getAlumniParcoursInjector();


    }


    public function getDetails(): array
    {
        return [
            'Numéro étudiant' => $this->numEtudiant,
            'Statut professionnel' => $this->statutActuel,
            'Profil LinkedIn' => $this->lienLinkedin,
            'Email secondaire' => $this->emailSecondaire,
            'Date de naissance' => $this->dateNaissance?->format('d/m/Y'),
            'Mentorat' => $this->dispoMentorat,
            'Témoignage' => $this->dispoTemoignage,
            'Participation à des jurys' => $this->dispoJury,
            'Recrutement de stagiaires' => $this->dispoRecrutement,
        ];
    }

    public function updateDetails(array $details) : self
    {
        parent::updateDetails($details);
        $this->setLienLinkedin($details["Profil LinkedIn"] ?? $this->lienLinkedin);
        $this->setStatutActuel($details["Statut professionnel"] ?? $this->statutActuel);
        $this->setDispoMentorat($details["Mentorat"] ?? $this->dispoMentorat);
        $this->setDispoTemoignage($details["Témoignage"] ?? $this->dispoTemoignage);
        $this->setDispoJury($details["Participation à des jurys"] ?? $this->dispoJury);
        $this->setDispoRecrutement($details["Recrutement de stagiaires"] ?? $this->dispoRecrutement);
        $this->setDateNaissance($details["Date de naissance"] ?? $this->dateNaissance);
        $this->setNomUsage($details["nom d'usage"] ?? $this->nomUsage);
        $this->setEmailSecondaire($details["Email secondaire"] ?? $this->emailSecondaire);
        if($details["EmailSecondaire"]){
            $this->nonce=VerificationEmail::createNonce();
            $this->est_verifie=false;
        }
        return $this;
    }

    public function getNumEtudiant(): ?int
    {
        return $this->numEtudiant;
    }

    public function setNumEtudiant(?int $numEtudiant): void
    {
        $this->numEtudiant = $numEtudiant;
    }

    public function getLienLinkedin(): ?string
    {
        return $this->lienLinkedin;
    }

    public function setLienLinkedin(?string $lienLinkedin): void
    {
        $this->lienLinkedin = $lienLinkedin;
    }

    public function getStatutActuel(): ?string
    {
        return $this->statutActuel;
    }

    public function setStatutActuel(?string $statutActuel): void
    {
        $this->statutActuel = $statutActuel;
    }

    public function isDispoMentorat(): ?bool
    {
        return $this->dispoMentorat;
    }

    public function setDispoMentorat(bool $dispoMentorat): void
    {
        $this->dispoMentorat = $dispoMentorat;
    }

    public function isDispoTemoignage(): ?bool
    {
        return $this->dispoTemoignage;
    }

    public function setDispoTemoignage(bool $dispoTemoignage): void
    {
        $this->dispoTemoignage = $dispoTemoignage;
    }

    public function isDispoJury(): ?bool
    {
        return $this->dispoJury;
    }

    public function setDispoJury(bool $dispoJury): void
    {
        $this->dispoJury = $dispoJury;
    }

    public function isDispoRecrutement(): ?bool
    {
        return $this->dispoRecrutement;
    }

    public function setDispoRecrutement(bool $dispoRecrutement): void
    {
        $this->dispoRecrutement = $dispoRecrutement;
    }

    public function getDateNaissance(): DateTime
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(DateTime $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    }

    public function getNomUsage(): ?string
    {
        return $this->nomUsage;
    }

    public function setNomUsage(?string $nomUsage): void
    {
        $this->nomUsage = $nomUsage;
    }

    public function getEmailSecondaire(): ?string
    {
        return $this->emailSecondaire;
    }

    public function setEmailSecondaire(?string $emailSecondaire): void
    {
        $this->emailSecondaire = $emailSecondaire;
    }

    /**
     * @return AlumniParcours[]
     */
    function getAlumniParcours(): array {
        if(is_null($this->diplomes)) $this->diplomes = $this->injector?->findForAlumni($this->id) ?? [];

        return $this->diplomes;
    }

    function getNamedDepartements(): array
    {
        return array_map(function($alumniParcours) {
            return $alumniParcours->getParcours()->nomDepartement;
        }, $this->getAlumniParcours());
    }

    function hasDepartement(string $departement): bool
    {
        return array_any($this->getAlumniParcours(), fn($alumniParcours) => $alumniParcours->hasDepartement($departement));

    }

    public function getNonce(): string
    {
        return $this->nonce;
    }

    public function setNonce(string $nonce): void
    {
        $this->nonce = $nonce;
    }

    public function isEstVerifie(): bool
    {
        return $this->est_verifie;
    }

    public function setEstVerifie(bool $est_verifie): void
    {
        $this->est_verifie = $est_verifie;
    }


}