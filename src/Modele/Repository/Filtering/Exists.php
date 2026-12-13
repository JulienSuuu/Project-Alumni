<?php

namespace WebApp\Modele\Repository\Filtering;

final class Exists extends FilterColumn
{
    public function toSql(string $column, callable $nextParam): array
    {
        $table = (string) ($this->options['table'] ?? '');
        $correlation = (string) ($this->options['correlation'] ?? '');

        if ($table === '' || $correlation === '') {
            return ['', []];
        }

        $values = is_array($this->value) ? $this->value : [$this->value];
        $placeholders = [];
        $params = [];

        foreach ($values as $item) {
            if ($item === null || $item === '' || is_array($item)) {
                continue;
            }
            $param = $nextParam($this->key);
            $placeholders[] = $param;
            $params[$param] = $item;
        }

        if ($placeholders === []) {
            return ['', []];
        }

        $inClause = count($placeholders) === 1
            ? "{$column} = {$placeholders[0]}"
            : "{$column} IN (" . implode(', ', $placeholders) . ')';

        $sql = "EXISTS (SELECT 1 FROM {$table} WHERE {$correlation} AND {$inClause})";

        return [$sql, $params];
    }

    public static function getOperator(): string
    {
        return 'exists';
    }
}
