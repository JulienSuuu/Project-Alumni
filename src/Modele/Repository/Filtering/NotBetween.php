<?php

namespace WebApp\Modele\Repository\Filtering;

final class NotBetween extends Between
{
    public static function getOperator(): string
    {
        return 'not_between';
    }

    public function toSql(string $column, callable $nextParam): array
    {
        return $this->buildBetweenSql($column, $nextParam, true, 'AND');
    }
}