<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\builder;

use DateTime;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;

/**
 * @template-extends BuilderUtilisateur<Alumni, BuilderAlumni>
 */
class BuilderAlumni extends BuilderUtilisateur
{
    private ?int $numEtudiant = null;
    private ?string $lienLinkedin = null;
    private ?string $statutActuel = null;
    private ?bool $dispoMentorat = null;
    private ?bool $dispoTemoignage = null;
    private ?bool $dispoJury = null;
    private ?bool $dispoRecrutement = null;

    private ?DateTime $dateNaissance = null;
    private ?string $nomUsage = null;
    private ?string $emailSecondaire = null;

    private ?AlumniParcoursInjectorInterface $injector = null;

    public function getNumEtudiant(): ?int
    {
        return $this->numEtudiant;
    }

    /**
     * @param int|null $numEtudiant
     * @return BuilderAlumni
     */
    public function setNumEtudiant(?int $numEtudiant): BuilderUtilisateur
    {
        $this->numEtudiant = $numEtudiant;
        return $this->self();
    }


    public function getLienLinkedin(): ?string
    {
        return $this->lienLinkedin;
    }

    /**
     * @param string|null $lienLinkedin
     * @return BuilderAlumni
     */
    public function setLienLinkedin(?string $lienLinkedin): BuilderUtilisateur
    {
        $this->lienLinkedin = $lienLinkedin;
        return $this->self();

    }

    public function getStatutActuel(): ?string
    {
        return $this->statutActuel;

    }

    /**
     * @param string|null $statutActuel
     * @return BuilderAlumni
     */
    public function setStatutActuel(?string $statutActuel): BuilderUtilisateur
    {
        $this->statutActuel = $statutActuel;
        return $this->self();

    }

    public function isDispoMentorat(): ?bool
    {
        return $this->dispoMentorat;
    }

    /**
     * @param bool $dispoMentorat
     * @return BuilderAlumni
     */
    public function setDispoMentorat(bool $dispoMentorat): BuilderUtilisateur
    {
        $this->dispoMentorat = $dispoMentorat;
        return $this->self();

    }


    public function isDispoTemoignage(): ?bool
    {
        return $this->dispoTemoignage;
    }

    /**
     * @param bool $dispoTemoignage
     * @return BuilderAlumni
     */
    public function setDispoTemoignage(bool $dispoTemoignage): BuilderUtilisateur
    {
        $this->dispoTemoignage = $dispoTemoignage;
        return $this->self();

    }

    public function isDispoJury(): ?bool
    {
        return $this->dispoJury;
    }

    /**
     * @param bool $dispoJury
     * @return BuilderAlumni
     */
    public function setDispoJury(bool $dispoJury): BuilderUtilisateur
    {
        $this->dispoJury = $dispoJury;
        return $this->self();

    }

    public function isDispoRecrutement(): ?bool
    {
        return $this->dispoRecrutement;
    }

    /**
     * @param bool $dispoRecrutement
     * @return BuilderAlumni
     */
    public function setDispoRecrutement(bool $dispoRecrutement): BuilderUtilisateur
    {
        $this->dispoRecrutement = $dispoRecrutement;
        return $this->self();

    }

    public function getDateNaissance(): DateTime
    {
        return $this->dateNaissance;
    }

    /**
     * @param string|DateTime $dateNaissance
     * @return BuilderAlumni
     */
    public function setDateNaissance(string|DateTime $dateNaissance): BuilderUtilisateur
    {
        $this->dateNaissance = is_string($dateNaissance) ? date_create($dateNaissance) : $dateNaissance;
        return $this->self();
    }

    public function getNomUsage(): ?string
    {
        return $this->nomUsage;
    }

    /**
     * @param string|null $nomUsage
     * @return BuilderAlumni
     */
    public function setNomUsage(?string $nomUsage): BuilderUtilisateur
    {
        $this->nomUsage = $nomUsage;
        return $this->self();

    }

    public function getEmailSecondaire(): ?string
    {
        return $this->emailSecondaire;
    }

    /**
     * @param string|null $emailSecondaire
     * @return BuilderAlumni
     */
    public function setEmailSecondaire(?string $emailSecondaire): BuilderUtilisateur
    {
        $this->emailSecondaire = $emailSecondaire;
        return $this->self();

    }

    public function setAlumniParcoursInjector(AlumniParcoursInjectorInterface $injector): BuilderUtilisateur {
        $this->injector = $injector;
        return $this->self();
    }

    public function getAlumniParcoursInjector(): ?AlumniParcoursInjectorInterface {
        return $this->injector;
    }

    function build(): Utilisateur
    {
        return new Alumni($this);
    }

    function self(): BuilderUtilisateur
    {
        return $this;
    }
}