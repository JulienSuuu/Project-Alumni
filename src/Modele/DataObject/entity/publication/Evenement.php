<?php

namespace WebApp\Modele\DataObject\entity\publication;

use DateTime;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderEvenement;
use WebApp\Modele\DataObject\enum\TypeEvenement;

class Evenement extends Publication
{
	private DateTime|null $heureDebut;
	private DateTime|null $heureFin;
	private TypeEvenement|null $typeEvenement;
	public function __construct(BuilderEvenement $builder) {
		parent::__construct($builder);
        $this->heureDebut = $builder->getHeureDebut();
        $this->heureFin = $builder->getHeureFin();
        $this->typeEvenement = $builder->getTypeEvenement();
	}

    public function getHeureDebut(): DateTime
    {
        return $this->heureDebut;
    }

    public function setHeureDebut(DateTime $heureDebut): void
    {
        $this->heureDebut = $heureDebut;
    }

    public function getHeureFin(): DateTime
    {
        return $this->heureFin;
    }

    public function setHeureFin(DateTime $heureFin): void
    {
        $this->heureFin = $heureFin;
    }

    public function getTypeEvenement(): ?TypeEvenement
    {
        return $this->typeEvenement;
    }

    public function setTypeEvenement(TypeEvenement $typeEvenement): void
    {
        $this->typeEvenement = $typeEvenement;
    }

    public function getDepartementsCibles()
    {
        return [];
    }


}