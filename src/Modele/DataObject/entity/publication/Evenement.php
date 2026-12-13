<?php

namespace WebApp\Modele\DataObject\entity\publication;

use DateTime;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderEvenement;
use WebApp\Modele\DataObject\enum\TypeEvenement;

class Evenement extends Publication
{
	private DateTime $heureDebut;
	private DateTime $heureFin;
	private TypeEvenement $typeEvenement;
	public function __construct(BuilderEvenement $builder) {
		parent::__construct($builder);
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

    public function getTypeEvenement(): TypeEvenement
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