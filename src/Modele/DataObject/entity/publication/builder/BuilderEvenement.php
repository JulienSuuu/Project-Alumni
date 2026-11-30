<?php

namespace WebApp\Modele\DataObject\entity\publication\builder;

use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\entity\publication\Publication;

class BuilderEvenement extends BuilderPublication
{

	function self(): BuilderPublication
	{
		return $this;
	}

	function build(): Publication
	{
		return new Evenement($this);
	}
}