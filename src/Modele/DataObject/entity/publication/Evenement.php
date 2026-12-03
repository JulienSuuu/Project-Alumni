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
}