<?php

namespace WebApp\Modele\Repository\Filtering;

final class Contains extends FilterColumn
{
    public function toSql(string $column, callable $nextParam): array
    {
        $clean = is_scalar($this->value) ? trim((string) $this->value) : '';
        if ($clean === '') {
            return ['', []];
        }

        $param = $nextParam($this->key);
        return ["{$column} ILIKE {$param}", [$param => '%' . $clean . '%']];
    }


    public static function getOperator(): string
    {
        return 'like';
    }
}