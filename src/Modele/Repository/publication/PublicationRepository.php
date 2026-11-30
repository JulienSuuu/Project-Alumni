<?php

namespace WebApp\Modele\Repository\publication;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\Repository\base\JoinableRepository;

/**
 * @template E of Publication
 */
abstract class PublicationRepository extends JoinableRepository
{
	protected function getEntityName(): string
	{
		return "publication";
	}

	protected function getPrimaryKeyName(): string
	{
		return "id";
	}

	protected function getColumns(): array
	{
		return [
			"id",
			"titre",
			"contenu",
			"datePublication",
			"dureeDeVie",
			"idCreateur",
			"etatPublication",
			"image"
		];
	}

	protected function getMutableColumns(): array
	{
		return [
			"titre",
			"contenu",
			"datePublication",
			"dureeDeVie",
			"idCreateur",
			"etatPublication",
			"image"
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
			"id" => $entity->getId(),
			"titre" => $entity->getTitre(),
			"contenu" => $entity->getContenu(),
			"datePublication" => $entity->getDatePublication(),
			"dureeDeVie" => $entity->getDureeDeVie(),
			"idCreateur" => $entity->getIdCreateur(),
			"etatPublication" => $entity->getEtatPublication(),
			"image" => $entity->getImage()
		];
	}

	protected function formatMutableData(Entity $entity): array
	{
		return [
			"titre" => $entity->getTitre(),
			"contenu" => $entity->getContenu(),
			"datePublication" => $entity->getDatePublication(),
			"dureeDeVie" => $entity->getDureeDeVie(),
			"idCreateur" => $entity->getIdCreateur(),
			"etatPublication" => $entity->getEtatPublication(),
			"image" => $entity->getImage()
		];
	}
}