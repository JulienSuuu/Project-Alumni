<?php

namespace WebApp\Modele\Repository\publication;

use DateMalformedStringException;
use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderEvenement;
use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\entity\utilisateur\extension\EvenementData;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\builder\JoinSqlQueryBuilder;
use WebApp\Modele\Repository\builder\PaginatedSqlQueryBuilder;
use WebApp\Modele\Repository\builder\Pagination;
use WebApp\Modele\Repository\builder\SqlQueryBuilder;
use WebApp\Modele\Repository\config\EvenementQueryConfig;

#[Repository]
class EvenementRepository extends PublicationRepository
{


    public function __construct(private EvenementQueryConfig $evenementQueryConfig)
    {
    }

    protected function getChildColumns(): array
	{
		return ["idevenement"];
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
		return [];
	}

	protected function getJoinCondition(): string
	{
		return "p.idpublication = e.idevenement";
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

	protected function formatMutableChildData(Entity $entity): array
	{
		return [];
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


    public function getTotal(array $where = [], array $filters = []): int
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        [$sql, $params] = new SqlQueryBuilder()
            ->fromConfig(
                config: $this->evenementQueryConfig,
                whereCriteria: $where
            )
            ->buildCount();

        $stmt = $pdo->prepare($sql);

        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value);
        }

        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    /**
     * @param array<string, mixed> $filters
     * @param array<string, array<string, mixed>> $where
     * @return EvenementData[]
     * @throws DateMalformedStringException
     */
    public function getPage(
        int $page,
        int $parPage = 10,
        array $filters = [],
        array $where = [],
        ?string $sortKey = "dateDebut",
        ?string $direction = null,
    ): array {
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $builderPag = new PaginatedSqlQueryBuilder()
            ->paginate(new Pagination($page, $parPage))
            ->fromConfig(
                config: $this->evenementQueryConfig,
                filters: $filters,
                sortKey: $sortKey,
                direction: $direction,
                whereCriteria: $where,
            );

        $builder = new JoinSqlQueryBuilder($builderPag)
            ->join("publications p", "p.idpublication = evenements.idevenement");

        $builder = new JoinSqlQueryBuilder($builder)
            ->leftJoin("cibler_departement_evenement cde", "cde.idevenement = evenements.idevenement");

        [$sql, $params] = $builder->build();

        $stmt = $pdo->prepare($sql);

        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value);
        }

        if ($builderPag->getLimit() !== null && $builderPag->getOffset() !== null) {
            $stmt->bindValue(':limit', $builderPag->getLimit(), PDO::PARAM_INT);
            $stmt->bindValue(':offset', $builderPag->getOffset(), PDO::PARAM_INT);
        }

        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(function ($row) {return $this->create($row);}, $rows);
    }



}