<?php

namespace WebApp\Modele\DataObject\entity\publication;

use WebApp\Modele\DataObject\entity\publication\builder\BuilderOffre;
use WebApp\Modele\DataObject\enum\TypeOffre;

class Offre extends Publication
{
    private ?string $nomEntrepriseRecrutante;
    private ?string $localisation;
    private ?int $niveauRecherche;
    private ?string $motsCles;
    private ?TypeOffre $typeOffre;

    /** @var string[] */
    private array $departements;

    public function __construct(BuilderOffre $builder)
    {
        parent::__construct($builder);
        $this->nomEntrepriseRecrutante = $builder->getNomEntrepriseRecrutante();
        $this->localisation = $builder->getLocalisation();
        $this->niveauRecherche = $builder->getNiveauRecherche();
        $this->motsCles = $builder->getMotsCles();
        $this->typeOffre = $builder->getTypeOffre();
        $this->departements = $builder->getDepartements();
    }

    public function getNomEntrepriseRecrutante(): ?string
    {
        return $this->nomEntrepriseRecrutante;
    }

    public function getLocalisation(): ?string
    {
        return $this->localisation;
    }

    public function getNiveauRecherche(): ?int
    {
        return $this->niveauRecherche;
    }

    public function getMotsCles(): ?string
    {
        return $this->motsCles;
    }

    public function getTypeOffre(): ?TypeOffre
    {
        return $this->typeOffre;
    }

    /**
     * @return string[]
     */
    public function getDepartements(): array
    {
        return $this->departements;
    }
}