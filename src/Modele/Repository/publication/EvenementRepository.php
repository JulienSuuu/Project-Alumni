<?php

namespace WebApp\Modele\Repository\publication;

use DateMalformedStringException;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderEvenement;
use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\enum\EtatEvenement;

#[Repository]
class EvenementRepository extends PublicationRepository
{

	protected function getChildColumns(): array
	{
		return [
			"idevenement",
			"typeevenement",
			"heuredebut",
			"heurefin"
		];
	}

	protected function getChildEntityName(): string
	{
		return "evenement";
	}

	protected function getChildPrimaryKeyName(): string
	{
		return "idevenement";
	}

	protected function getChildMutableColumns(): array
	{
		return ["typeevenement"];
	}

	protected function getJoinCondition(): string
	{
		return "";
	}

	/**
	 * @param Evenement $entity
	 * @return array
	 */
	protected function formatChildData(Entity $entity): array
	{
		return [
			"idevenement" => $entity->id
		];
	}

	/**
	 * @param Evenement $entity
	 * @return array
	 */
	protected function formatMutableChildData(Entity $entity): array
	{
		return [
			"typeevenement" => $entity->getTypeEvenement()
		];
	}

	/**
	 * @throws DateMalformedStringException
	 */
	protected function create(array $data): Entity
	{
		return new BuilderEvenement()
			->setDataFromDb($data)
			->build();
	}

}