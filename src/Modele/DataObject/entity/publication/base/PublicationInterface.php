<?php

namespace WebApp\Modele\DataObject\entity\publication\base;

use WebApp\Modele\DataObject\entity\base\Entity;

interface PublicationInterface extends Entity
{
	function getId() : string;
}