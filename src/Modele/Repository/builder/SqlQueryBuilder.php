<?php

namespace WebApp\Modele\Repository\builder;

use WebApp\Modele\Repository\config\TableQueryConfigInterface;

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
     * @param array<string, array<string, mixed>> $criteria
     * @param array<string, string> $allowedColumns [clé_filtre => colonne_sql]
     */
    public function applyCriteriaWhere(array $criteria, array $allowedColumns): self
    {
        foreach ($criteria as $operator => $items) {
            if (!is_array($items)) {
                continue;
            }

            foreach ($items as $key => $value) {
                if (!isset($allowedColumns[$key])) {
                    continue;
                }

                $column = $allowedColumns[$key];

                match ($operator) {
                    'equals' => $this->applyMultiScalar($column, $value, $key, '=', 'OR'),
                    'not_equals' => $this->applyMultiScalar($column, $value, $key, '!=', 'AND'),
                    'inf' => $this->applyMultiScalar($column, $value, $key, '<', 'OR'),
                    'sup' => $this->applyMultiScalar($column, $value, $key, '>', 'OR'),
                    'between' => $this->applyMultiBetween($column, $value, $key, false, 'OR'),
                    'not_between' => $this->applyMultiBetween($column, $value, $key, true, 'AND'),
                    'any' => $this->applyMultiAny($column, $value, $key),
                    default => null,
                };
            }
        }

        return $this->self();
    }

    /**
     * @param mixed $value Scalaire ou liste de scalaires
     */
    private function applyMultiScalar(
        string $column,
        mixed $value,
        string $key,
        string $sqlOp,
        string $booleanJoin
    ): void {
        $values = is_array($value) ? $value : [$value];
        $parts = [];

        foreach ($values as $item) {
            if ($item === null || $item === '' || is_array($item)) {
                continue;
            }
            $param = $this->normalizeParamName($key);
            $parts[] = "{$column} {$sqlOp} {$param}";
            $this->params[$param] = $item;
        }

        if ($parts === []) {
            return;
        }

        $this->whereParts[] = count($parts) === 1
            ? $parts[0]
            : '(' . implode(" {$booleanJoin} ", $parts) . ')';
    }

    /**
     * Génère (:p1 = ANY(colonne) OR :p2 = ANY(colonne)) à partir d'un scalaire ou d'un tableau.
     */
    private function applyMultiAny(
        string $column,
        mixed $value,
        string $key,
        string $booleanJoin = 'OR'
    ): void {
        $values = is_array($value) ? $value : [$value];
        $parts = [];

        foreach ($values as $item) {
            if ($item === null || $item === '' || is_array($item)) {
                continue;
            }
            $param = $this->normalizeParamName($key);
            $parts[] = "{$param} = ANY({$column})";
            $this->params[$param] = $item;
        }

        if ($parts === []) {
            return;
        }

        $this->whereParts[] = count($parts) === 1
            ? $parts[0]
            : '(' . implode(" {$booleanJoin} ", $parts) . ')';
    }

    /**
     * @param mixed $rangeOrList Une plage ['min' => ..., 'max' => ...] ou une liste de plages
     */
    private function applyMultiBetween(
        string $column,
        mixed $rangeOrList,
        string $key,
        bool $negated,
        string $booleanJoin
    ): void {
        if (!is_array($rangeOrList)) {
            return;
        }

        if (isset($rangeOrList['min']) || isset($rangeOrList['max'])) {
            $mins = is_array($rangeOrList['min'] ?? null)
                ? array_values($rangeOrList['min'])
                : [$rangeOrList['min'] ?? null];
            $maxs = is_array($rangeOrList['max'] ?? null)
                ? array_values($rangeOrList['max'])
                : [$rangeOrList['max'] ?? null];

            $count = max(count($mins), count($maxs));
            $ranges = [];
            for ($i = 0; $i < $count; $i++) {
                $ranges[] = [
                    'min' => $mins[$i] ?? null,
                    'max' => $maxs[$i] ?? null,
                ];
            }
        } elseif (array_is_list($rangeOrList) && isset($rangeOrList[0]) && is_array($rangeOrList[0])) {
            $ranges = $rangeOrList;
        } else {
            $ranges = [$rangeOrList];
        }

        $parts = [];
        $sqlBetween = $negated ? 'NOT BETWEEN' : 'BETWEEN';

        foreach ($ranges as $range) {
            if (!is_array($range)) {
                continue;
            }

            $rawMin = $range['min'] ?? ($range[0] ?? null);
            $rawMax = $range['max'] ?? ($range[1] ?? null);

            $min = is_scalar($rawMin) ? trim((string) $rawMin) : '';
            $max = is_scalar($rawMax) ? trim((string) $rawMax) : '';

            if ($min === '' || $max === '') {
                continue;
            }

            $pMin = $this->normalizeParamName($key . '_min');
            $pMax = $this->normalizeParamName($key . '_max');
            $parts[] = "{$column} {$sqlBetween} {$pMin} AND {$pMax}";
            $this->params[$pMin] = $min;
            $this->params[$pMax] = $max;
        }

        if ($parts === []) {
            return;
        }

        $this->whereParts[] = count($parts) === 1
            ? $parts[0]
            : '(' . implode(" {$booleanJoin} ", $parts) . ')';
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

        if ($this->orderByParts !== []) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orderByParts);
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

        $this->applyExactFilters($filters, $config->getAllowedFilters());

        if ($whereCriteria !== []) {
            $this->applyCriteriaWhere($whereCriteria, $config->getAllowedFilters());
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
        $sql = "SELECT COUNT({$column}) AS total FROM {$this->from}";

        if ($this->whereParts !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $this->whereParts);
        }

        return [$sql, $this->params];
    }
}