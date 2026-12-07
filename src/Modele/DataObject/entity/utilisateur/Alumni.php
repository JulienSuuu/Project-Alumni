<?php

namespace WebApp\Modele\DataObject\entity\utilisateur;

use DateMalformedStringException;
use DateTime;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\utilisateur\base\AlumniAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\DepartementAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;

class Alumni extends Utilisateur implements AlumniAwareInterface, DepartementAwareInterface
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
            'numEtudiant' => $this->numEtudiant,
            'statutPro' => $this->statutActuel,
            'lienLinkedin' => $this->lienLinkedin,
            'emailSecondaire' => $this->emailSecondaire,
            'Date de naissance' => $this->dateNaissance?->format('d/m/Y'),
            'Mentorat' => $this->dispoMentorat,
            'Témoignage' => $this->dispoTemoignage,
            'Participation à des jurys' => $this->dispoJury,
            'Recrutement de stagiaires' => $this->dispoRecrutement,
        ];
    }

    /**
     * @throws DateMalformedStringException
     */
    public function updateDetails(array $details) : self
    {
        parent::updateDetails($details);
        $this->setNumEtudiant($details["numEtudiant"] ?? $this->numEtudiant);
        $this->setLienLinkedin($details["lienLinkedin"] ?? $this->lienLinkedin);
        $this->setStatutActuel($details["statutPro"] ?? $this->statutActuel);
        $this->setDispoMentorat(isset($details["disponibilites"]["mentorat"]));     // true si la case est cochée (elle apparait)
        $this->setDispoTemoignage(isset($details["disponibilites"]["temoignage"])); // false si la case est décochée (elle n'apparait pas)
        $this->setDispoJury(isset($details["disponibilites"]["jury"]));
        $this->setDispoRecrutement(isset($details["disponibilites"]["recrutement"]));
        $this->setDateNaissance(isset($details["dateNaissance"]) ? new DateTime($details["dateNaissance"]) : $this->dateNaissance);
        $this->setNomUsage($details["nomUsage"] ?? $this->nomUsage);
        $this->setEmailSecondaire($details["emailSecondaire"] ?? $this->emailSecondaire);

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

    function hasDepartement(string|array $departement): bool
    {
        if(is_string($departement)){
            return in_array($departement, $this->getNamedDepartements());
        }

        return array_any($this->getNamedDepartements(), fn(string $d) => in_array($d, $departement, true));
    }
}