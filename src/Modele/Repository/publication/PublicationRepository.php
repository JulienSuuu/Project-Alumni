<?php

namespace WebApp\Modele\Repository\publication;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\Departement;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\DataObject\enum\EtatPublication;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\base\JoinableRepository;
use WebApp\Modele\Repository\base\PaginatedJoinableRepository;
use WebApp\Modele\Repository\builder\JoinSqlQueryBuilder;
use WebApp\Modele\Repository\builder\PaginatedSqlQueryBuilder;
use WebApp\Modele\Repository\builder\Pagination;
use WebApp\Modele\Repository\builder\SqlQueryInterface;

/**
 * @template E of Publication
 * @template-extends PaginatedJoinableRepository<E>
 */
abstract class PublicationRepository extends PaginatedJoinableRepository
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
			"dateDebut",
			"dateFin",
			"etatpublication",
			"affiche",
			"dateexpiration"
		];
	}

	protected function getMutableColumns(): array
	{
		return [
			"titrepublication",
			"descriptionpublication",
			"datePublication",
			"dateDebut",
			"dateFin",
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
	 * @param Publication $entity
	 * @return array
	 */
	protected function formatData(Entity $entity): array
	{
		return [
			"idpublication" => $entity->getId(),
			"datePublication" => $entity->getDatePublication()->format("Y-m-d\TH:i"),
			"descriptionpublication" => $entity->getContenu(),
			"titrepublication" => $entity->getTitre(),
			"dateDebut" => $entity->getDateDebut()->format("Y-m-d\TH:i"),
			"dateFin" => $entity->getDateFin()->format("Y-m-d\TH:i"),
			"etatpublication" => $entity->getEtat()->value,
			"affiche" => $entity->getAffiche(),
			"dateexpiration" => $entity->getDateExpiration()->format("Y-m-d"),
		];
	}

    protected function customizeQueryBuilder(SqlQueryInterface $builder): SqlQueryInterface
    {
        return new JoinSqlQueryBuilder($builder)
            ->join("publications p", "p.idpublication = " . $this->getChildEntityName() . "." . $this->getChildPrimaryKeyName());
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