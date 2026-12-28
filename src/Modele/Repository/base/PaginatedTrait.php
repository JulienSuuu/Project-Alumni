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
 * Trait fournissant l'implémentation de la pagination et du comptage délégués
 * à un {@see PaginatedLookupRepository} pour les dépôts d'entités `E`.
 *
 * S'appuie sur {@see SqlQueryBuilder} et {@see PaginatedSqlQueryBuilder} pour assembler les
 * requêtes depuis la configuration du dépôt, avec un point d'extension optionnel
 * ({@see customizeQueryBuilder()}) pour injecter des clauses complémentaires (ex. jointures).
 *
 * @template E of Entity
 */
trait PaginatedTrait
{
    /**
     * Dépôt de pagination utilisé pour exécuter les requêtes de page et de comptage.
     */
    private PaginatedLookupRepository $paginationLookup;

    /**
     * Initialise la dépendance de pagination du trait.
     *
     * @param PaginatedLookupRepository $repository Dépôt sous-jacent de pagination.
     *
     * @return void
     */
    protected function initPagination(
        PaginatedLookupRepository $repository,
    ): void {
        $this->paginationLookup = $repository;
    }

    /**
     * Exécute la requête SQL paginée via le dépôt de pagination configuré.
     *
     * @param SqlQueryInterface $builder Builder SQL personnalisé ou de base.
     * @param PaginatedSqlQueryBuilder $paginated Builder paginé porteur des métadonnées de pagination.
     *
     * @return PDOStatement|false
     */
    public function executePageQuery(
        SqlQueryInterface $builder,
        PaginatedSqlQueryBuilder $paginated
    ): PDOStatement|false {
        return $this->paginationLookup->executePageQuery($builder, $paginated);
    }

    /**
     * Exécute une requête de comptage correspondant au builder SQL fourni.
     *
     * @param SqlQueryInterface $builder Builder SQL de comptage.
     *
     * @return int
     */
    public function executeCountQuery(SqlQueryInterface $builder): int
    {
        return $this->paginationLookup->executeCountQuery($builder);
    }

    /**
     * Résout la taille de page effective ou plafonnée selon la configuration du dépôt.
     *
     * @param int $perPage Taille de page demandée.
     *
     * @return int
     */
    public function getMaxPage(int $perPage): int
    {
        return $this->paginationLookup->getMaxPage($this->getConfig(), $perPage);
    }

    /**
     * Méthode permettant aux dépôts concrets d'altérer ou d'enrichir le builder SQL
     * (ex. jointures) avant exécution.
     *
     * @param SqlQueryInterface $builder Builder SQL initialisé depuis la configuration.
     *
     * @return SqlQueryInterface
     */
    protected function customizeQueryBuilder(SqlQueryInterface $builder): SqlQueryInterface
    {
        return $builder;
    }

    /**
     * Calcule le nombre total d'entités correspondant aux filtres et critères fournis.
     *
     * @param array<string, array<string, mixed>> $where Conditions `WHERE` structurées.
     * @param array<string, mixed> $filters Filtres métier appliqués à la requête.
     *
     * @return int
     */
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
     * Récupère une page d'entités ainsi que les métadonnées de pagination.
     *
     * @param int $page Numéro de page demandé (indexé à partir de `1`).
     * @param int $parPage Nombre d'éléments par page souhaité (par défaut `10`).
     * @param array<string, mixed> $filters Filtres métier appliqués à la requête.
     * @param array<string, array<string, mixed>> $where Conditions `WHERE` structurées.
     * @param string|null $sortKey Clé de tri cible, ou `null` pour l'ordre par défaut.
     * @param string|null $direction Direction de tri (`'ASC'` ou `'DESC'`), ou `null`.
     *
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
     * Retourne la configuration de requête tabulaire et de pagination du dépôt.
     *
     * @return TableQueryConfigInterface&PaginatedConfigInterface
     */
    abstract public function getConfig(): TableQueryConfigInterface&PaginatedConfigInterface;
}
