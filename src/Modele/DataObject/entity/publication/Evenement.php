<?php

namespace WebApp\Modele\DataObject\entity\publication;

use WebApp\Modele\DataObject\entity\publication\builder\BuilderEvenement;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderPublication;

class Evenement extends Publication
{
	public function __construct(BuilderEvenement $builder) {
		parent::__construct($builder);
	}
}