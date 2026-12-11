<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use DateTime;
use Random\RandomException;
use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\DataObject\enum\TypeEvenement;

class BuilderEvenement extends BuilderPublication
{
	private ?DateTime $heureDebut = null;
	private ?DateTime $heureFin = null;
	private ?TypeEvenement $typeEvenement;

	function self(): BuilderPublication
	{
		return $this;
	}

	/**
	 * @throws RandomException
	 */
	function build(): Publication
	{
		return new Evenement($this);
	}

	public function getHeureDebut(): ?DateTime
	{
		return $this->heureDebut;
	}

	public function setHeureDebut(?DateTime $heureDebut): BuilderPublication
	{
		$this->heureDebut = $heureDebut;return $this->self();
	}

	public function getHeureFin(): ?DateTime
	{
		return $this->heureFin;
	}

	public function setHeureFin(?DateTime $heureFin): BuilderPublication
	{
		$this->heureFin = $heureFin;return $this->self();
	}

	public function getTypeEvenement(): ?TypeEvenement
	{
		return $this->typeEvenement;
	}

	public function setTypeEvenement(?TypeEvenement $typeEvenement): BuilderPublication
	{
		$this->typeEvenement = $typeEvenement;return $this->self();
	}
}