<?php

namespace WebApp\Modele\Repository\publication;

use DateMalformedStringException;
use Exception;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderEvenement;
use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\DataObject\enum\EtatEvenement;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;

#[Repository]
class EvenementRepository extends PublicationRepository
{
	protected function getPrimaryKeyName(): string
	{
		return $this->getChildPrimaryKeyName();
	}

	protected function getChildColumns(): array
	{
		return [
			"idevenement",
			"typeevenement",
			"heuredebut",
			"heurefin",
			"idauteur",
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
			"idauteur" => $entity->getIdCreateur(),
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

	/**
	 * @param Departement[] $departements
	 * @return array
	 * @throws DateMalformedStringException
	 * @throws Exception
	 */
	public function getEvenementsByDepartement(array $departements): array
	{
		$result = [];
		$pdo = ConnexionBaseDeDonnees::getPdo();
		$statement = $pdo->prepare(
			"SELECT idevenement FROM cibler_departement_evenement WHERE nomdepartement = :nomdepartement"
		);
		foreach (array_keys($departements) as $departement) {
			$statement->execute(["nomdepartement" => $departement]);
			foreach ($statement as $ids) {
				var_dump($ids["idevenement"]);
				$result[] = $this->findByPrimaryKey($ids["idevenement"]);
			}
		}

		return array_values(array_unique($result, SORT_REGULAR));
	}

	/**
	 * @throws Exception
	 */
	public function assignDepartement(array $departements, Publication $event): void
	{
		foreach ($departements as $departement) {
			$sql = "INSERT INTO cibler_departement_evenement VALUES (:idevenement, :nomdepartement)";
			$pdo = ConnexionBaseDeDonnees::getPdo();
			$statement = $pdo->prepare($sql);
			$statement->execute([
				"idevenement" => $event->getId(),
				"nomdepartement" => $departement
			]);
		}
	}
}