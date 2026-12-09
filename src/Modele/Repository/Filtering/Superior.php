<?php

namespace WebApp\Modele\Repository\Filtering;

final class Superior extends FilterColumn
{
    public static function getOperator(): string
    {
        return 'sup';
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
            $parts[] = "{$param} = ANY({$column})";
            $params[$param] = $item;
        }

        return [$this->joinParts($parts, 'OR'), $params];
    }
}