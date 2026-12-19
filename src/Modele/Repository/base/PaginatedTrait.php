<?php

namespace WebApp\Modele\Repository\base;

use PDO;
use PDOStatement;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\builder\PaginatedResult;
use WebApp\Modele\Repository\builder\PaginatedSqlQueryBuilder;
use WebApp\Modele\Repository\builder\Pagination;
use WebApp\Modele\Repository\builder\SqlQueryBuilder;
use WebApp\Modele\Repository\builder\SqlQueryInterface;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedLookupRepository;

/**
 * @template E of Entity
 */
trait PaginatedTrait
{
    private PaginatedLookupRepository $paginationLookup;

    protected function initPagination(
        PaginatedLookupRepository $repository,
    ): void {
        $this->paginationLookup = $repository;
    }

    public function executePageQuery(
        SqlQueryInterface $builder,
        PaginatedSqlQueryBuilder $paginated
    ): PDOStatement|false {
        return $this->paginationLookup->executePageQuery($builder, $paginated);
    }

    public function executeCountQuery(SqlQueryInterface $builder): int
    {
        return $this->paginationLookup->executeCountQuery($builder);
    }

    public function getMaxPage(int $perPage): int
    {
        return $this->paginationLookup->getMaxPage($this->getConfig(), $perPage);
    }


    protected function customizeQueryBuilder(SqlQueryInterface $builder): SqlQueryInterface
    {
        return $builder;
    }

    public function getTotal(array $where = [], array $filters = []): int
    {
        $builder = new SqlQueryBuilder()
            ->fromConfig(
                config: $this->getConfig(),
                filters: $filters,
                whereCriteria: $where
            );

        return $this->executeCountQuery($this->customizeQueryBuilder($builder));
    }

    /**
     * @return PaginatedResult<E>
     */
    public function getPage(
        int $page,
        int $parPage = 10,
        array $filters = [],
        array $where = [],
        ?string $sortKey = null,
        ?string $direction = null
    ): PaginatedResult {
        $parPage = $this->getMaxPage($parPage);

        $builderPag = new PaginatedSqlQueryBuilder()
            ->paginate(new Pagination($page, $parPage))
            ->fromConfig(
                config: $this->getConfig(),
                filters: $filters,
                sortKey: $sortKey,
                direction: $direction,
                whereCriteria: $where
            );

        $builder = $this->customizeQueryBuilder($builderPag);
        $stmt = $this->executePageQuery($builder, $builderPag);
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

        return new PaginatedResult(
            array_map(fn(array $row) => $this->create($row), $rows),
            $builderPag->getPagination()
        );
    }


    /**
     * @return TableQueryConfigInterface&PaginatedConfigInterface
     */
    abstract public function getConfig(): TableQueryConfigInterface&PaginatedConfigInterface;
}
