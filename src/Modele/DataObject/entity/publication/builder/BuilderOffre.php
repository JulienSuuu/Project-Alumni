<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use WebApp\Modele\DataObject\entity\publication\Offre;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\DataObject\enum\TypeOffre;

class BuilderOffre extends BuilderPublication
{
    private ?string $nomEntrepriseRecrutante = null;
    private ?string $localisation = null;
    private ?int $niveauRecherche = null;
    private ?string $motsCles = null;
    private ?TypeOffre $typeOffre = null;

    /** @var string[] */
    private array $departements = [];

    public function getNomEntrepriseRecrutante(): ?string
    {
        return $this->nomEntrepriseRecrutante;
    }

    public function setNomEntrepriseRecrutante(?string $nomEntreprise): self
    {
        $this->nomEntrepriseRecrutante = $nomEntreprise;
        return $this;
    }

    public function getLocalisation(): ?string
    {
        return $this->localisation;
    }

    public function setLocalisation(?string $localisation): self
    {
        $this->localisation = $localisation;
        return $this;
    }

    public function getNiveauRecherche(): ?int
    {
        return $this->niveauRecherche;
    }

    public function setNiveauRecherche(?int $niveauRecherche): self
    {
        $this->niveauRecherche = $niveauRecherche;
        return $this;
    }

    public function getMotsCles(): ?string
    {
        return $this->motsCles;
    }

    public function setMotsCles(?string $motsCles): self
    {
        $this->motsCles = $motsCles;
        return $this;
    }

    public function getTypeOffre(): ?TypeOffre
    {
        return $this->typeOffre;
    }

    public function setTypeOffre(string|TypeOffre|null $typeOffre): self
    {
        if (is_string($typeOffre)) {
            $this->typeOffre = TypeOffre::tryFrom(strtolower($typeOffre));
        } else {
            $this->typeOffre = $typeOffre;
        }
        return $this;
    }

    /**
     * @return string[]
     */
    public function getDepartements(): array
    {
        return $this->departements;
    }

    /**
     * @param string[] $departements
     */
    public function setDepartements(array $departements): self
    {
        $this->departements = $departements;
        return $this;
    }

    public function self(): BuilderPublication
    {
        return $this;
    }

    public function build(): Publication
    {
        return new Offre($this);
    }
}