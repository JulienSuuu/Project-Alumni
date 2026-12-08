<?php

namespace WebApp\Modele\Repository\Filtering;

final class Any extends FilterColumn
{
    public function toSql(string $column, callable $nextParam): array
    {
        $values = is_array($this->value) ? $this->value : [$this->value];
        $parts = [];
        $params = [];

        foreach ($values as $item) {
            if ($item === null || $item === '' || is_array($item)) {
                continue;
            }
            $param = $nextParam($this->key);
            $parts[] = "{$param} = ANY({$column})";
            $params[$param] = $item;
        }

        if ($parts === []) {
            return ['', []];
        }

        $sql = count($parts) === 1 ? $parts[0] : '(' . implode(' OR ', $parts) . ')';
        return [$sql, $params];
    }

    public static function getOperator(): string
    {
        return 'any';
    }
}

