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
 * Builder de requêtes SQL `SELECT` et `COUNT` paramétrées (compatible PostgreSQL)
 * à partir d'une configuration tabulaire ({@see TableQueryConfigInterface}), de filtres exacts,
 * de critères dynamiques ({@see FilterColumn}) et d'options de tri/groupement.
 *
 * @template B of SqlQueryBuilder
 * @implements SqlQueryInterface
 */
class SqlQueryBuilder implements SqlQueryInterface
{
    /**
     * Clause `SELECT`.
     */
    private string $select = '*';

    /**
     * Table ou sous-requête source de la clause `FROM`.
     */
    private string $from = '';

    /**
     * Fragments de conditions combinés avec `AND` dans la clause `WHERE`.
     *
     * @var list<string>
     */
    private array $whereParts = [];

    /**
     * Paramètres nommés PDO associés aux clauses construites.
     *
     * @var array<string, mixed>
     */
    private array $params = [];

    /**
     * Expressions de tri assemblées pour la clause `ORDER BY`.
     *
     * @var list<string>
     */
    private array $orderByParts = [];

    /**
     * Compteur utilisé pour dédoublonner les noms de paramètres PDO.
     */
    private int $paramCounter = 0;

    /**
     * Classes de filtres autorisées par défaut lors de l'évaluation de critères `WHERE`.
     *
     * @var list<class-string<FilterColumn>>
     */
    private array $registeredFilterClasses = [
        Equals::class,
        NotEquals::class,
        Inferior::class,
        Superior::class,
        Between::class,
        NotBetween::class,
        Any::class,
        In::class,
        Exists::class,
    ];

    /**
     * Colonnes ou expressions de regroupement pour la clause `GROUP BY`.
     *
     * @var list<string>
     */
    private array $groupByParts = [];

    /**
     * Définit la table cible de la clause `FROM`.
     *
     * @param string $table Nom de la table ou expression source.
     *
     * @return B
     */
    public function from(string $table): self
    {
        $this->from = $table;
        return $this->self();
    }

    /**
     * Définit la projection de la clause `SELECT`.
     *
     * @param string $select Liste de colonnes ou expressions SQL.
     *
     * @return B
     */
    public function select(string $select): self
    {
        $this->select = $select;
        return $this->self();
    }

    /**
     * Ajoute une ou plusieurs colonnes à la clause `GROUP BY` en évitant les doublons.
     *
     * @param string|list<string> $columns Colonne unique ou liste de colonnes.
     *
     * @return B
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

    /**
     * Ajoute une condition d'égalité paramétrée (`colonne = :param`) si la valeur est renseignée.
     *
     * @param string $column Colonne SQL cible.
     * @param mixed $value Valeur à comparer (`null` ou `''` sont ignorés).
     * @param string|null $paramName Nom de paramètre souhaité, ou `null` pour dériver de `$column`.
     *
     * @return B
     */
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
     * Ajoute un filtre de recherche plein texte insensible à la casse via `CONCAT_WS` et `ILIKE`.
     *
     * @param list<string> $columns Colonnes incluses dans la concaténation.
     * @param string|null $term Terme recherché (ignoré si vide après `trim()`).
     * @param string $paramName Préfixe du paramètre PDO (par défaut `'recherche'`).
     *
     * @return B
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
     * Applique des critères `WHERE` structurés (`[opérateur => [clé => valeur]]`) en résolvant
     * dynamiquement les instances de {@see FilterColumn} autorisées.
     *
     * @param array<string, array<string, mixed>> $criteria Critères groupés par opérateur.
     * @param array<string, string|array{column: string, filters?: list<class-string<FilterColumn>>, options?: array<string, mixed>}> $allowedFilters Définition des filtres autorisés.
     *
     * @return B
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
     * Résout et configure le premier {@see FilterColumn} compatible avec l'opérateur donné.
     *
     * @param string $operator Opérateur de critère (ex. `'equals'`, `'not_equals'`).
     * @param string $key Clé de filtre logique.
     * @param mixed $value Valeur associée au filtre.
     * @param list<class-string<FilterColumn>> $candidateClasses Classes de filtres candidates.
     * @param array<string, mixed> $options Options complémentaires passées au filtre.
     *
     * @return FilterColumn|null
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
     * Applique des filtres d'égalité exacte à partir d'un tableau clé/valeur et d'une liste blanche.
     *
     * @param array<string, mixed> $filters Valeurs de filtres reçues.
     * @param array<string, array{column: string, filters?: list<class-string<FilterColumn>>, options?: array<string, mixed>}> $allowedColumns Définitions de colonnes autorisées.
     *
     * @return B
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
     * Remplace la clause `ORDER BY` selon une clé de tri et une direction normalisée (`ASC`/`DESC`).
     *
     * @param string|null $sortKey Clé de tri demandée.
     * @param string|null $direction Direction souhaitée (`'ASC'` ou `'DESC'`).
     * @param array<string, string> $sortExpressions Expressions SQL contenant le jeton `{DIR}`.
     * @param string $defaultSql Expression SQL de repli contenant le jeton `{DIR}`.
     *
     * @return B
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
     * Ajoute une liste ordonnée de clauses `ORDER BY` à partir d'expressions autorisées.
     *
     * @param array<int|string, array{key?: string, dir?: string}|string> $sorts Tris demandés.
     * @param array<string, string> $sortExpressions Expressions SQL contenant le jeton `{DIR}`.
     * @param string|null $defaultSql Expression de repli si aucun tri valide n'est appliqué.
     *
     * @return B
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

    /**
     * Normalise et dédoublonne un nom de paramètre nommé PDO (préfixé par `:`).
     *
     * @param string $name Nom brut ou colonne source.
     * @param array<string, mixed> $params Paramètres déjà réservés dans le contexte courant.
     *
     * @return string
     */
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
     * Peuple le builder à partir d'une configuration de requête tabulaire, de filtres et de tris.
     *
     * @param TableQueryConfigInterface $config Configuration source de la table.
     * @param array<string, mixed> $filters Filtres simples (dont `recherche`).
     * @param string|null $sortKey Clé de tri unique si `$orderByList` est vide.
     * @param string|null $direction Direction de tri (`'ASC'` ou `'DESC'`).
     * @param array<string, array<string, mixed>> $whereCriteria Critères `WHERE` avancés.
     * @param array<int|string, array{key?: string, dir?: string}|string> $orderByList Tris multiples.
     *
     * @return B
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
     * Retourne l'instance courante typée selon le template `B` pour préserver le chaînage fluide.
     *
     * @return B
     */
    public function self(): self
    {
        return $this;
    }

    /**
     * Assemble une requête de comptage (`SELECT COUNT(...) AS total`), en encapsulant
     * une sous-requête si un `GROUP BY` est actif.
     *
     * @param string $column Colonne ou expression comptée (par défaut `'*'`).
     *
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
