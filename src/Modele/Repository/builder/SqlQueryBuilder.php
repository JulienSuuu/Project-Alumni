<?php

namespace WebApp\Modele\Repository\builder;

use WebApp\Modele\Repository\config\TableQueryConfigInterface;

/**
 * @template B of SqlQueryBuilder
 */
class SqlQueryBuilder
{
    private string $select = '*';
    private string $from = '';

    /** @var string[] */
    private array $whereParts = [];

    /** @var array<string, mixed> */
    private array $params = [];

    private string $orderBySql = '';
    private int $paramCounter = 0;

    public function from(string $table): self
    {
        $this->from = $table;
        return $this->self();
    }

    public function select(string $select): self
    {
        $this->select = $select;
        return $this->self();
    }

    public function whereEquals(string $column, mixed $value, ?string $paramName = null): self
    {
        if ($value === null || $value === '') {
            return $this->self();
        }

        $param = $this->normalizeParamName($paramName ?? $column);
        $this->whereParts[] = "{$column} = {$param}";
        $this->params[$param] = $value;

        return $this->self();
    }

    /**
     * @param string[] $columns
     */
    public function whereSearch(array $columns, ?string $term, string $paramName = 'recherche'): self
    {
        $clean = $term !== null ? trim($term) : '';
        if ($clean === '' || $columns === []) {
            return $this->self();
        }

        $param = $this->normalizeParamName($paramName);
        $concatExpr = 'CONCAT_WS(\' \', ' . implode(', ', $columns) . ')';
        $this->whereParts[] = "{$concatExpr} ILIKE {$param}";
        $this->params[$param] = '%' . $clean . '%';

        return $this->self();
    }

    /**
     * @param array<string, string> $allowedColumns [clé_filtre => colonne_sql]
     * @param array<string, mixed> $filters
     */
    public function applyExactFilters(array $filters, array $allowedColumns): self
    {
        foreach ($filters as $key => $value) {
            if (!isset($allowedColumns[$key])) {
                continue;
            }
            $this->whereEquals($allowedColumns[$key], $value, $key);
        }

        return $this->self();
    }

    /**
     * @param array<string, string> $sortExpressions [clé_tri => expression_sql_sans_direction]
     */
    public function orderByMap(
        ?string $sortKey,
        ?string $direction,
        array $sortExpressions,
        string $defaultSql
    ): self {
        $dir = strtoupper((string) $direction) === 'ASC' ? 'ASC' : 'DESC';

        if ($sortKey !== null && isset($sortExpressions[$sortKey])) {
            $expr = $sortExpressions[$sortKey];
            $this->orderBySql = 'ORDER BY ' . str_replace('{DIR}', $dir, $expr);
        } else {
            $this->orderBySql = 'ORDER BY ' . str_replace('{DIR}', $dir, $defaultSql);
        }

        return $this->self();
    }

    /**
     * @return array{0: string, 1: array<string, mixed>}
     */
    public function build(): array
    {
        $sql = "SELECT {$this->select} FROM {$this->from}";

        if ($this->whereParts !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $this->whereParts);
        }

        if ($this->orderBySql !== '') {
            $sql .= ' ' . $this->orderBySql;
        }

        return [$sql, $this->params];
    }

    private function normalizeParamName(string $name): string
    {
        $clean = preg_replace('/[^a-zA-Z0-9_]/', '_', ltrim($name, ':')) ?: 'param';
        $candidate = ':' . $clean;

        if (!isset($this->params[$candidate])) {
            return $candidate;
        }

        $this->paramCounter++;
        return ':' . $clean . '_' . $this->paramCounter;
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function fromConfig(
        TableQueryConfigInterface $config,
        array $filters = [],
        ?string $sortKey = null,
        ?string $direction = null
    ): self {
        $this->from = $config->getTable();

        $this->whereSearch(
            $config->getSearchColumns(),
            isset($filters['recherche']) ? (string) $filters['recherche'] : null
        );

        $this->applyExactFilters($filters, $config->getAllowedFilters());

        $this->orderByMap(
            $sortKey,
            $direction,
            $config->getSortExpressions(),
            $config->getDefaultSort()
        );

        return $this->self();
    }

    /**
     * @return B
     */
    public function self(): self {
        return $this;
    }

    /**
     * @return array{0: string, 1: array<string, mixed>}
     */
    public function buildCount(string $column = '*'): array
    {
        $sql = "SELECT COUNT({$column}) AS total FROM {$this->from}";

        if ($this->whereParts !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $this->whereParts);
        }

        return [$sql, $this->params];
    }
}