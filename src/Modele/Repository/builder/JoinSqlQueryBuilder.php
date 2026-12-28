<?php

namespace WebApp\Modele\Repository\builder;

use WebApp\Modele\Repository\base\JoinableRepository;

/**
 * Décorateur de {@see SqlQueryInterface} ajoutant la prise en charge des jointures SQL
 * (`INNER`, `LEFT`, `RIGHT`) autour d'un builder interne.
 *
 * @implements SqlQueryInterface
 */
class JoinSqlQueryBuilder implements SqlQueryInterface
{
    /**
     * Clauses de jointure SQL assemblées (ex. `INNER JOIN table ON ...`).
     *
     * @var list<string>
     */
    private array $joins = [];

    /**
     * @param SqlQueryInterface $inner Builder SQL décoré.
     */
    public function __construct(private SqlQueryInterface $inner)
    {
    }

    /**
     * Retourne le builder interne décoré pour appeler ses méthodes spécifiques (`where`, `fromConfig`, etc.).
     *
     * @return SqlQueryInterface
     */
    public function inner(): SqlQueryInterface
    {
        return $this->inner;
    }

    /**
     * Ajoute une jointure SQL à la requête.
     *
     * Toute valeur de `$type` hors de `INNER`, `LEFT` ou `RIGHT` est repliée sur `INNER`.
     *
     * @param string $table Table ou sous-requête jointe (avec alias éventuel).
     * @param string $onCondition Condition de jointure (`ON ...`).
     * @param string $type Type de jointure (`'INNER'`, `'LEFT'` ou `'RIGHT'`).
     *
     * @return self
     */
    public function join(string $table, string $onCondition, string $type = 'INNER'): self
    {
        $joinType = strtoupper(trim($type));
        if (!in_array($joinType, ['INNER', 'LEFT', 'RIGHT'], true)) {
            $joinType = 'INNER';
        }

        $this->joins[] = "{$joinType} JOIN {$table} ON {$onCondition}";
        return $this->self();
    }

    /**
     * Raccourci pour ajouter une jointure `LEFT JOIN`.
     *
     * @param string $table Table ou sous-requête jointe (avec alias éventuel).
     * @param string $onCondition Condition de jointure (`ON ...`).
     *
     * @return self
     */
    public function leftJoin(string $table, string $onCondition): self
    {
        return $this->join($table, $onCondition, 'LEFT');
    }

    /**
     * Assemble la requête `SELECT` avec les jointures injectées avant `WHERE`, `GROUP BY`,
     * `ORDER BY` ou `LIMIT`.
     *
     * @return array{0: string, 1: array<string, mixed>}
     */
    public function build(): array
    {
        [$sql, $params] = $this->inner->build();

        if ($this->joins === []) {
            return [$sql, $params];
        }

        return [$this->injectJoins($sql), $params];
    }

    /**
     * Assemble la requête de comptage (`COUNT`) avec les jointures injectées si nécessaire.
     *
     * @return array{0: string, 1: array<string, mixed>}
     */
    public function buildCount(): array
    {
        [$sql, $params] = $this->inner->buildCount();

        if ($this->joins === []) {
            return [$sql, $params];
        }

        return [$this->injectJoins($sql), $params];
    }

    /**
     * Insère les clauses `JOIN` dans une requête SQL juste avant la première clause terminale.
     *
     * @param string $sql Requête SQL issue du builder interne.
     *
     * @return string
     */
    private function injectJoins(string $sql): string
    {
        $joinClause = ' ' . implode(' ', $this->joins);

        if (preg_match('/\b(WHERE|GROUP BY|ORDER BY|LIMIT)\b/i', $sql, $match, PREG_OFFSET_CAPTURE)) {
            $pos = $match[0][1];
            return substr($sql, 0, $pos) . $joinClause . ' ' . substr($sql, $pos);
        }

        return $sql . $joinClause;
    }

    /**
     * Retourne le décorateur courant pour maintenir la chaîne d'appels.
     *
     * @return JoinSqlQueryBuilder
     */
    public function self(): JoinSqlQueryBuilder
    {
        return $this;
    }
}
