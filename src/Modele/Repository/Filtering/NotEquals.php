<?php

namespace WebApp\Modele\Repository\Filtering;

final class NotEquals extends FilterColumn
{
    public static function getOperator(): string
    {
        return 'not_equals';
    }

    public function toSql(string $column, callable $nextParam): array
    {
        $values = $this->normalizeScalarList($this->value);
        if ($values === []) {
            return ['', []];
        }

        $parts = [];
        $params = [];
        foreach ($values as $item) {
            $param = $nextParam($this->key);
            $parts[] = "{$column} != {$param}";
            $params[$param] = $item;
        }

        return [$this->joinParts($parts, 'AND'), $params];
    }
}