<?php

namespace WebApp\Modele\Repository\publication;

use DateMalformedStringException;
use Exception;
use PDO;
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
			'SELECT p.idpublication AS id,
				p.titrepublication AS titre,
       			p.descriptionpublication AS description,
       			p.datepublication AS "datePublication",
       			p.dateexpiration AS "dureeDeVie",
       			p.datedebut AS "dateDebut",
       			p.datefin AS "dateFin",
				p.affiche,
       			p.etatpublication AS etat,
       			e.idauteur AS "idCreateur",
       			e.heuredebut, e.heurefin, e.typeevenement,
       			e.idevenement
         		FROM cibler_departement_evenement c
         		JOIN evenements e ON e.idevenement = c.idevenement
         		JOIN publications p ON p.idpublication = e.idevenement
         		WHERE c.nomdepartement = :nomdepartement'
		);

		foreach (array_keys($departements) as $departement) {
			$statement->execute(["nomdepartement" => $departement]);
			foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
				$result[$row['idevenement']] = $row;
			}
		}

		return array_values($result);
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