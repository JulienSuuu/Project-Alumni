<?php

namespace WebApp\Modele\DataObject;

use DateTime;
use WebApp\Modele\Repository\CandidatureRepository;

readonly class CandidatureDTO
{
    public DateTime $dateNaissance;
    public DateTime $anneeObtention;

    public function __construct(
        public string $id,
        public string $nomCandidat,
        public string $prenomCandidat,
        public string $email,
        string $dateNaissance,
        public int $numEtudiant,
        string $anneeObtention,
        public string $tokenAccess,
        public string $diplome,
        public Parcours $parcours,
        public EtatCandidature $etat = EtatCandidature::ATTENTE
    )
    {
        $this->dateNaissance = DateTime::createFromFormat('Y-m-d', $dateNaissance);
        $this->anneeObtention = DateTime::createFromFormat('Y', $anneeObtention);
    }
}

