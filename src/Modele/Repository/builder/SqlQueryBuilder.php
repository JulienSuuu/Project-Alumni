<?php

namespace WebApp\Modele\Repository\builder;

use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\Filtering\Any;
use WebApp\Modele\Repository\Filtering\Between;
use WebApp\Modele\Repository\Filtering\Equals;
use WebApp\Modele\Repository\Filtering\Exists;
use WebApp\Modele\Repository\Filtering\FilterColumn;
use WebApp\Modele\Repository\Filtering\In;
use WebApp\Modele\Repository\Filtering\Inferior;
use WebApp\Modele\Repository\Filtering\NotBetween;
use WebApp\Modele\Repository\Filtering\NotEquals;
use WebApp\Modele\Repository\Filtering\Superior;

/**
 * @template B of SqlQueryBuilder
 */
class SqlQueryBuilder implements SqlQueryInterface
{
    private string $select = '*';
    private string $from = '';

    /** @var string[] */
    private array $whereParts = [];

    /** @var array<string, mixed> */
    private array $params = [];

    /** @var string[] */
    private array $orderByParts = [];

    private int $paramCounter = 0;

    /** @var list<class-string<FilterColumn>> */
    private array $registeredFilterClasses = [
        Equals::class,
        NotEquals::class,
        Inferior::class,
        Superior::class,
        Between::class,
        NotBetween::class,
        Any::class,
        In::class,
        Exists::class
    ];
    /** @var string[] */
    private array $groupByParts = [];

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

    /**
     * @param string|string[] $columns
     */
    public function groupBy(string|array $columns): self
    {
        $items = is_array($columns) ? $columns : [$columns];

        foreach ($items as $col) {
            $col = trim($col);
            if ($col !== '' && !in_array($col, $this->groupByParts, true)) {
                $this->groupByParts[] = $col;
            }
        }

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
     * @param array<string, array<string, mixed>> $criteria
     * @param array<string, string>|array<string, array{column: string, filters?: list<class-string<FilterColumn>>}> $allowedFilters
     */
    public function applyCriteriaWhere(array $criteria, array $allowedFilters): self
    {
        foreach ($criteria as $operator => $items) {
            if (!is_string($operator) || !is_array($items)) {
                continue;
            }

            foreach ($items as $key => $value) {
                if (!is_string($key) || !isset($allowedFilters[$key])) {
                    continue;
                }

                $entry = $allowedFilters[$key];
                $column = is_array($entry) ? ($entry['column'] ?? null) : $entry;
                if (!is_string($column) || $column === '') {
                    continue;
                }

                $candidateClasses = (is_array($entry) && isset($entry['filters']))
                    ? $entry['filters']
                    : $this->registeredFilterClasses;

                $options = is_array($entry) ? ($entry['options'] ?? []) : [];

                $filter = $this->resolveFilterInstance($operator, $key, $value, $candidateClasses, $options);
                if ($filter === null) {
                    continue;
                }

                [$sql, $params] = $filter->toSql(
                    $column,
                    fn(string $name, array $params = []): string => $this->normalizeParamName($name, $params)
                );

                if ($sql !== '') {
                    $this->whereParts[] = $sql;
                    $this->params = array_merge($this->params, $params);
                }
            }
        }

        return $this->self();
    }

    /**
     * @param list<class-string<FilterColumn>> $candidateClasses
     */
    private function resolveFilterInstance(
        string $operator,
        string $key,
        mixed $value,
        array $candidateClasses,
        array $options = []
    ): ?FilterColumn {
        foreach ($candidateClasses as $filterClass) {
            if ($filterClass::supports($operator)) {
                $instance = $filterClass::on($key, $value, $options);
                return $options !== [] ? $instance->applyOptions($options) : $instance;
            }
        }

        return null;
    }

    /**
     * @param array<string, list<string, FilterColumn[]>> $allowedColumns [clé_filtre => colonne_sql]
     * @param array<string, mixed> $filters
     */
    public function applyExactFilters(array $filters, array $allowedColumns): self
    {
        foreach ($filters as $key => $value) {
            if (!isset($allowedColumns[$key])) {
                continue;
            }
            $this->whereEquals($allowedColumns[$key]['column'], $value, $key);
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
            $this->orderByParts = [str_replace('{DIR}', $dir, $expr)];
        } else {
            $this->orderByParts = [str_replace('{DIR}', $dir, $defaultSql)];
        }

        return $this->self();
    }

    /**
     * @param array<int, array{key?: string, dir?: string}>|array<string, string> $sorts
     * @param array<string, string> $sortExpressions [clé_tri => expression_sql_sans_direction]
     */
    public function applyOrderByList(array $sorts, array $sortExpressions, ?string $defaultSql = null): self
    {
        foreach ($sorts as $k => $v) {
            if (is_array($v)) {
                $sortKey = $v['key'] ?? null;
                $direction = $v['dir'] ?? null;
            } else {
                $sortKey = is_string($k) ? $k : null;
                $direction = is_string($v) ? $v : null;
            }

            if ($sortKey === null || !isset($sortExpressions[$sortKey])) {
                continue;
            }

            $dir = strtoupper((string) $direction) === 'ASC' ? 'ASC' : 'DESC';
            $this->orderByParts[] = str_replace('{DIR}', $dir, $sortExpressions[$sortKey]);
        }

        if ($this->orderByParts === [] && $defaultSql !== null && $defaultSql !== '') {
            $dir = strtoupper((string) ($sorts['default_dir'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
            $this->orderByParts[] = str_replace('{DIR}', $dir, $defaultSql);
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

        if ($this->groupByParts !== []) {
            $sql .= ' GROUP BY ' . implode(', ', $this->groupByParts);
        }

        if ($this->orderByParts !== []) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orderByParts);
        }

        return [$sql, $this->params];
    }


    private function normalizeParamName(string $name, array $params = []): string
    {
        $clean = preg_replace('/[^a-zA-Z0-9_]/', '_', ltrim($name, ':')) ?: 'param';
        $candidate = ':' . $clean;
        if (!isset($this->params[$candidate]) && !isset($params[$candidate])) {
            return $candidate;
        }

        $this->paramCounter++;
        return ':' . $clean . '_' . $this->paramCounter;
    }

    /**
     * @param array<string, mixed> $filters
     * @param array<string, array<string, mixed>> $whereCriteria
     * @param array<int, array{key?: string, dir?: string}>|array<string, string> $orderByList
     */
    public function fromConfig(
        TableQueryConfigInterface $config,
        array $filters = [],
        ?string $sortKey = null,
        ?string $direction = null,
        array $whereCriteria = [],
        array $orderByList = []
    ): self {
        $this->from = $config->getTable();

        $this->whereSearch(
            $config->getSearchColumns(),
            isset($filters['recherche']) ? (string) $filters['recherche'] : null
        );

        $this->applyExactFilters($filters, $config->getFilterDefinitions());

        if ($whereCriteria !== []) {
            $this->applyCriteriaWhere($whereCriteria, $config->getFilterDefinitions());
        }

        if ($orderByList !== []) {
            $this->applyOrderByList($orderByList, $config->getSortExpressions(), $config->getDefaultSort());
        } else {
            $this->orderByMap(
                $sortKey,
                $direction,
                $config->getSortExpressions(),
                $config->getDefaultSort()
            );
        }

        return $this->self();
    }

    /**
     * @return B
     */
    public function self(): self
    {
        return $this;
    }

    /**
     * @return array{0: string, 1: array<string, mixed>}
     */
    public function buildCount(string $column = '*'): array
    {
        if ($this->groupByParts === []) {
            $sql = "SELECT COUNT({$column}) AS total FROM {$this->from}";

            if ($this->whereParts !== []) {
                $sql .= ' WHERE ' . implode(' AND ', $this->whereParts);
            }

            return [$sql, $this->params];
        }

        $groupCols = implode(', ', $this->groupByParts);
        $innerSql = "SELECT {$groupCols} FROM {$this->from}";

        if ($this->whereParts !== []) {
            $innerSql .= ' WHERE ' . implode(' AND ', $this->whereParts);
        }

        $innerSql .= " GROUP BY {$groupCols}";

        $sql = "SELECT COUNT(*) AS total FROM ({$innerSql}) AS grouped_count";

        return [$sql, $this->params];
    }

}