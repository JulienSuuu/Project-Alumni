<?php

namespace WebApp\Modele\Repository\config;

use WebApp\Modele\Repository\Filtering\FilterColumn;

interface TableQueryConfigInterface
{
    public function getTable(): string;

    /**
     * @return string[]
     */
    public function getSearchColumns(): array;

    /**
     * @return array<string, array{column: string, filters: list<class-string<FilterColumn>>}>
     */
    public function getFilterDefinitions(): array;

    /**
     * @return array<string, string> [clé_tri => expression_sql_avec_{DIR}]
     */
    public function getSortExpressions(): array;

    public function getDefaultSort(): string;
}