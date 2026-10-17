<?php

namespace WebApp\Modele\DataObject;

use DateTime;

readonly class CandidatureDTO
{
    public DateTime $dateNaissance;
    public DateTime $anneeObtention;
    public DateTime $dateDepot;
    public ?DateTime $dateCloturation;

    public function __construct(
        public string $nomCandidat,
        public string $prenomCandidat,
        public string $email,
        string $dateNaissance,
        public ?string $numEtudiant,
        string $anneeObtention,
        string $dateDepot,
        ?string $dateCloturation,
        public string $tokenAccess,
        public string $diplome,
        public ?Parcours $parcours = null,
        public EtatCandidature $etat = EtatCandidature::ATTENTE,
        public ?int $id = null
    ) {
        $this->dateNaissance = DateTime::createFromFormat('Y-m-d', $dateNaissance);
        $this->anneeObtention = DateTime::createFromFormat('Y', $anneeObtention);
        $this->dateDepot = DateTime::createFromFormat('Y-m-d', $dateDepot);
        $this->dateCloturation = $dateCloturation !== null ? DateTime::createFromFormat('Y-m-d', $dateCloturation) : null;
    }
}