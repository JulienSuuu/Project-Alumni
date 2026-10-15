<?php

namespace WebApp\Modele\DataObject;

use Cassandra\Date;
use DateTime;
use WebApp\Modele\Repository\CandidatureRepository;

readonly class CandidatureDTO implements Entity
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
        public int $numEtudiant,
        string $anneeObtention,
        string $dateDepot,
        ?string $dateCloturation,
        public string $tokenAccess,
        public string $diplome,
        public Parcours $parcours,
        public EtatCandidature $etat = EtatCandidature::ATTENTE,
        public ?int $id = null
    )
    {
        $this->dateNaissance = DateTime::createFromFormat('Y-m-d', $dateNaissance);
        $this->anneeObtention = DateTime::createFromFormat('Y', $anneeObtention);
        $this->dateDepot = DateTime::createFromFormat('Y-m-d', $dateDepot);

        $dateCloturation != null ? $this->dateCloturation = DateTime::createFromFormat('Y-m-d', $dateCloturation) : $this->dateCloturation = null;


    }
}

