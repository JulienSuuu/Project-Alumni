<?php

namespace WebApp\Modele\DataObject\builder;

use DateTime;
use WebApp\Modele\DataObject\Alumni;
use WebApp\Modele\DataObject\Utilisateur;

/**
 * @template-extends BuilderUtilisateur<Alumni, BuilderAlumni>
 */
class BuilderAlumni extends BuilderUtilisateur
{
    private ?int $numEtudiant;
    private ?string $lienLinkedin = null;
    private ?string $statutActuel = null;
    private bool $dispoMentorat = false;
    private bool $dispoTemoignage = false;
    private bool $dispoJury = false;
    private bool $dispoRecrutement = false;

    private DateTime $dateNaissance;
    private ?string $nomUsage;
    private ?string $emailSecondaire;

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

    public function isDispoMentorat(): bool
    {
        return $this->dispoMentorat;
    }

    public function setDispoMentorat(bool $dispoMentorat): void
    {
        $this->dispoMentorat = $dispoMentorat;
    }

    public function isDispoTemoignage(): bool
    {
        return $this->dispoTemoignage;
    }

    public function setDispoTemoignage(bool $dispoTemoignage): void
    {
        $this->dispoTemoignage = $dispoTemoignage;
    }

    public function isDispoJury(): bool
    {
        return $this->dispoJury;
    }

    public function setDispoJury(bool $dispoJury): void
    {
        $this->dispoJury = $dispoJury;
    }

    public function isDispoRecrutement(): bool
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

    public function setDateNaissance(string|DateTime $dateNaissance): void
    {
        $this->dateNaissance = date_create($dateNaissance) ?? $dateNaissance;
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

    function build(): Utilisateur
    {
        return new Alumni($this);
    }

    function self(): BuilderUtilisateur
    {
        return $this;
    }
}