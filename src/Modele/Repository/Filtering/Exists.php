<?php

namespace WebApp\Modele\Repository\Filtering;

final class Exists extends FilterColumn
{
    private In $inClause;


    public function __construct(string $key, mixed $value, array $options = [])
    {
        parent::__construct($key, $value, $options);
        $this->inClause = In::on($key, $this->value);
    }

    public function toSql(string $column, callable $nextParam): array
    {

        $table =  ($this->options['table'] ?? '');
        $correlation = ($this->options['correlation'] ?? '');

        if ($table === '' || $correlation === '') {
            return ['', []];
        }

        [$sql, $params] = $this->inClause->toSql($column, $nextParam);

        $sql = "EXISTS (SELECT 1 FROM {$table} WHERE {$correlation} AND {$sql})";

        return [$sql, $params];
    }

    public static function getOperator(): string
    {
        return 'exists';
    }
}
