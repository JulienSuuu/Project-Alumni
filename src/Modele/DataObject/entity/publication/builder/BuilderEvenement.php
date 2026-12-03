<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use DateTime;
use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\entity\publication\Publication;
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
}