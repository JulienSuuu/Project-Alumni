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
			"datepublication",
            "datedebut",
            "datefin",
			"dateexpiration",
			"etatpublication",
			"affiche"
		];
	}

    protected function getMutableColumns(): array
    {
        return [
            "titrepublication",
            "descriptionpublication",
            "datedebut",
            "datefin",
            "dateexpiration",
            "etatpublication",
            "affiche"
        ];
    }

    /**
     * @param E $entity
     */
    protected function getEntityPrimaryKey(Entity $entity): int|string
    {
        return $entity->id;
    }

    /**
     * @param E $entity
     */
    protected function formatData(Entity $entity): array
    {
        return [
            "idpublication"          => $entity->getId(),
            "titrepublication"       => $entity->getTitre(),
            "descriptionpublication" => $entity->getContenu(),
            "datepublication"        => $entity->getDatePublication()->format('Y-m-d'),
            "datedebut"              => $entity->getDateDebut()?->format('Y-m-d'),
            "datefin"                => $entity->getDateFin()?->format('Y-m-d'),
            "dateexpiration"         => $entity->getDateExpiration()->format('Y-m-d'),
            "etatpublication"        => $entity->getEtatPublication()->value,
            "affiche"                => $entity->getAffiche(),
        ];
    }

    /**
     * @param E $entity
     */
    protected function formatMutableData(Entity $entity): array
    {
        return [
            "titrepublication"       => $entity->getTitre(),
            "descriptionpublication" => $entity->getContenu(),
            "datedebut"              => $entity->getDateDebut()?->format('Y-m-d'),
            "datefin"                => $entity->getDateFin()?->format('Y-m-d'),
            "dateexpiration"         => $entity->getDateExpiration()->format('Y-m-d'),
            "etatpublication"        => $entity->getEtatPublication()->value,
            "affiche"                => $entity->getAffiche(),
        ];
    }
}