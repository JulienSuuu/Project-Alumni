<?php

namespace WebApp\Modele\DataObject\entity;

use DateTime;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;
use WebApp\Modele\Repository\ParcoursRepository;

class CandidatureDTO implements Entity
{
    readonly public DateTime $dateNaissance;
    readonly public DateTime $anneeObtention;
    readonly public DateTime $dateDepot;
    private ?DateTime $dateCloturation;
    private ?string $nonce;
    private bool $est_verifie;

    private ?Parcours $parcours = null;

    public function __construct(
        readonly public string           $nomCandidat,
        readonly public string           $prenomCandidat,
        readonly string                  $email,
        string                           $dateNaissance,
        readonly public int|string|null $numEtudiant,
        string                           $anneeObtention,
        string                           $dateDepot,
        ?string                          $dateCloturation,
        readonly public string           $tokenAccess,
        readonly public ?string           $diplome,
        public readonly ?string           $nomparcours,
        ?string                            $nonce,
        bool                               $est_verifie,
        private EtatCandidature          $etat = EtatCandidature::ATTENTE,
        readonly public ?int             $id = null,
        private ?ParcoursInjectorInterface $injector = null

    )
    {
        $this->dateNaissance = DateTime::createFromFormat('Y-m-d', $dateNaissance);
        $this->anneeObtention = DateTime::createFromFormat('Y', $anneeObtention);
        $this->dateDepot = DateTime::createFromFormat('Y-m-d', $dateDepot);
        $this->nonce = $nonce;
        $this->est_verifie = $est_verifie ?? false;
        $dateCloturation != null ? $this->dateCloturation = DateTime::createFromFormat('Y-m-d', $dateCloturation) : $this->dateCloturation = null;
    }

    function getEtat(): EtatCandidature
    {return $this->etat;}

    function setEtat(EtatCandidature $etat): void
    {
        $this->etat = $etat;
    }

    function getDateCloturation(): ?DateTime{return $this->dateCloturation;}

    function setDateCloturation(DateTime $dateCloturation): void{$this->dateCloturation = $dateCloturation;}

    function formatDateDepot(string $format ): string
    {
        return $this->dateDepot->format($format);
    }

    function formatDateCloturation(string $format ): ?string{
        return $this->dateCloturation?->format($format) ?? null;
    }

    function formatDateNaissance(string $format ): string{
        return $this->dateNaissance->format($format);
    }

    public function isEstVerifie(): bool
    {
        return $this->est_verifie;
    }

    public function setEstVerifie(bool $est_verifie): void
    {
        $this->est_verifie = $est_verifie;
    }

    public function getNonce(): ?string
    {
        return $this->nonce;
    }

    public function setNonce(?string $nonce): void
    {
        $this->nonce = $nonce;
    }

    public function getParcours(): Parcours {
        if(is_null($this->parcours)){
            $this->parcours = $this->injector?->findByPrimaryKey($this->nomparcours) ?? null;
        }

        return $this->parcours;
    }





}
