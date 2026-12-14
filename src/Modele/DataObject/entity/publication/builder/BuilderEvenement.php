<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use DateMalformedStringException;
use DateTime;
use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\DataObject\enum\EtatPublication;
use WebApp\Modele\DataObject\enum\TypeEvenement;

class BuilderEvenement extends BuilderPublication
{
	private ?DateTime $heureDebut = null;
	private ?DateTime $heureFin = null;
	private ?TypeEvenement $typeEvenement = null;

	function self(): BuilderPublication
	{
		return $this;
	}

	function build(): Publication
	{
		return new Evenement($this);
	}

    public function setDataFromDb(array $data): self
    {
        parent::setDataFromDb($data);

        $heureDebut = $data['heureDebut'] ?? $data['heuredebut'] ?? null;
        if (!empty($heureDebut)) {
            $this->setHeureDebut(new DateTime((string) $heureDebut));
        }

        $heureFin = $data['heureFin'] ?? $data['heurefin'] ?? null;
        if (!empty($heureFin)) {
            $this->setHeureFin(new DateTime((string) $heureFin));
        }

        $type = $data['typeEvenement'] ?? $data['typeevenement'] ?? null;
        if (!empty($type)) {
            $this->setTypeEvenement($type);
        }

        return $this;
    }

    public function setTypeEvenement(null|string|TypeEvenement $typeEvenement): BuilderEvenement
    {
        if ($typeEvenement instanceof TypeEvenement) {
            $this->typeEvenement = $typeEvenement;
        } elseif (is_string($typeEvenement) && $typeEvenement !== '') {
            $this->typeEvenement = TypeEvenement::tryFrom($typeEvenement);
        } else {
            $this->typeEvenement = null;
        }

        return $this;
    }

    private function setHeureDebut(DateTime $param) : BuilderPublication
    {
        $this->heureDebut = $param;
        return $this;
    }

    public function setHeureFin(?DateTime $heureFin): BuilderPublication
    {
        $this->heureFin = $heureFin;
        return $this;
    }

    public function getHeureDebut(): ?DateTime
    {
        return $this->heureDebut;
    }

    public function getHeureFin(): ?DateTime
    {
        return $this->heureFin;
    }

    public function getTypeEvenement(): ?TypeEvenement
    {
        return $this->typeEvenement;
    }





}