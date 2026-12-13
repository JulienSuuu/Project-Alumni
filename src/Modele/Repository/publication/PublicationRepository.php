<?php

namespace WebApp\Modele\Repository\publication;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\base\JoinableRepository;
use WebApp\Modele\Repository\builder\PaginatedSqlQueryBuilder;
use WebApp\Modele\Repository\builder\Pagination;

/**
 * @template E of Publication
 */
abstract class PublicationRepository extends JoinableRepository
{
	protected function getEntityName(): string
	{
		return "publications";
	}

	protected function getPrimaryKeyName(): string
	{
		return "idpublication";
	}

	protected function getColumns(): array
	{
		return [
			"idpublication",
			"titrepublication",
			"descriptionpublication",
			"datePublication",
            "datedebut",
            "datefin",
			"dateexpiration",
			"etatPublication",
            "idCreateur",
			"affiche"
		];
	}

	protected function getMutableColumns(): array
	{
		return [
			"titrepublication",
			"descriptionpublication",
			"datePublication",
			"dateexpiration",
			"idCreateur",
			"etatPublication",
			"affiche"
		];
	}

	/**
	 * @param E $entity
	 * @return int|string
	 */
	protected function getEntityPrimaryKey(Entity $entity): int|string
	{
		return $entity->id;
	}

	/**
	 * @param E $entity
	 * @return array
	 */
	protected function formatData(Entity $entity): array
	{
		return [
			"idPublication" => $entity->getId(),
			"titrepublication" => $entity->getTitre(),
			"descriptionpublication" => $entity->getContenu(),
			"datePublication" => $entity->getDatePublication(),
			"dateexpiration" => $entity->getDureeDeVie(),
			"idCreateur" => $entity->getIdCreateur(),
			"etatPublication" => $entity->getEtatPublication(),
			"affiche" => $entity->getImage()
		];
	}

	protected function formatMutableData(Entity $entity): array
	{
		return [
			"titrepublication" => $entity->getTitre(),
			"descriptionpublication" => $entity->getContenu(),
			"dateexpiration" => $entity->getDureeDeVie(),
			"etatPublication" => $entity->getEtatPublication(),
			"affiche" => $entity->getImage()
		];
	}


}