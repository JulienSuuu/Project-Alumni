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
			"dureeDeVie" => $entity->getDureeDeVie(),
			"etatPublication" => $entity->getEtatPublication(),
			"image" => $entity->getImage()
		];
	}

    /**
     * @param array<string, mixed> $filters
     * @param array<string, array<string, mixed>> $where
     * @return Entity[]
     */
    public function getPage(
        int $page,
        int $parPage = 10,
        array $filters = [],
        array $where = [],
        ?string $sortKey = null,
        ?string $direction = null,
    ): array {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $builder = new PaginatedSqlQueryBuilder()
            ->paginate(new Pagination($page, $parPage))
            ->fromConfig(
                config: $this->getEvenementQueryConfig(),
                filters: $filters,
                sortKey: $sortKey,
                direction: $direction,
                whereCriteria: $where,
            );

        [$sql, $params] = $builder->build();

        $stmt = $pdo->prepare($sql);

        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value);
        }

        if ($builder->getLimit() !== null && $builder->getOffset() !== null) {
            $stmt->bindValue(':limit', $builder->getLimit(), PDO::PARAM_INT);
            $stmt->bindValue(':offset', $builder->getOffset(), PDO::PARAM_INT);
        }

        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $result = [];

        foreach ($rows as $row) {
            $result[] = $this->create($row);
        }

        return $result;
    }
}