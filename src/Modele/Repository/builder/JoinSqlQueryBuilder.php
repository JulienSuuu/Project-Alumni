<?php

namespace WebApp\Modele\Repository\builder;

use BadMethodCallException;

class JoinSqlQueryBuilder implements SqlQueryInterface
{

    public function __construct(private SqlQueryInterface $inner)
    {

    }

    /** @var string[] */
    private array $joins = [];

    public function join(string $table, string $onCondition, string $type = 'INNER'): self
    {
        $joinType = strtoupper(trim($type));
        if (!in_array($joinType, ['INNER', 'LEFT', 'RIGHT'], true)) {
            $joinType = 'INNER';
        }

        $this->joins[] = "{$joinType} JOIN {$table} ON {$onCondition}";
        return $this->self();
    }

    public function leftJoin(string $table, string $onCondition): self
    {
        return $this->join($table, $onCondition, 'LEFT');
    }

    /**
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

    public function buildCount(): array
    {
        [$sql, $params] = $this->inner->buildCount();

        if ($this->joins === []) {
            return [$sql, $params];
        }

        return [$this->injectJoins($sql), $params];
    }

    private function injectJoins(string $sql): string
    {
        $joinClause = ' ' . implode(' ', $this->joins);

        if (preg_match('/\b(WHERE|GROUP BY|ORDER BY|LIMIT)\b/i', $sql, $match, PREG_OFFSET_CAPTURE)) {
            $pos = $match[0][1];
            return substr($sql, 0, $pos) . $joinClause . ' ' . substr($sql, $pos);
        }

        return $sql . $joinClause;
    }

    public function __call(string $name, array $args): mixed
    {
        if (!method_exists($this->inner, $name)) {
            throw new BadMethodCallException(
                sprintf('La méthode %s::%s() n\'existe pas.', $this->inner::class, $name)
            );
        }

        $result = $this->inner->{$name}(...$args);

        if ($result === $this->inner) {
            return $this;
        }

        return $result;
    }

    function self(): SqlQueryInterface
    {
        return $this;
    }
}