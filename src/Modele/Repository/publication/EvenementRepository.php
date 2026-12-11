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
		return "evenements";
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
			"idevenement" => $entity->id,
			"typeevenement" => $entity->getTypeEvenement()->value,
			"heuredebut" => $entity->getHeureDebut()->format("H:i:s"),
			"heurefin" => $entity->getHeureFin()->format("H:i:s"),
		];
	}

	/**
	 * @param Evenement $entity
	 * @return array
	 */
	protected function formatMutableChildData(Entity $entity): array
	{
		return [
			"typeevenement" => $entity->getTypeEvenement()->value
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

//	public function getEvenementsByDepartement(array $departements): array {
//		foreach ($departements as $departement) {
//
//		}
//	}

}