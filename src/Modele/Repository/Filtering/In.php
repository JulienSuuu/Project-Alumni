<?php

namespace WebApp\Modele\Repository\Filtering;

final class In extends FilterColumn
{
    public function toSql(string $column, callable $nextParam): array
    {
        $values = is_array($this->value) ? $this->value : [$this->value];
        $placeholders = [];
        $params = [];

        foreach ($values as $item) {
            if ($item === null || $item === '' || is_array($item)) {
                continue;
            }

            $param = $nextParam($this->key, $params);
            $placeholders[] = $param;
            $params[$param] = $item;
        }

        if ($placeholders === []) {
            return ['', []];
        }

        $sql = count($placeholders) === 1
            ? "{$column} = {$placeholders[0]}"
            : "{$column} IN (" . implode(', ', $placeholders) . ')';

        return [$sql, $params];
    }

    public static function getOperator(): string
    {
        return 'in';
    }
}
