<?php

namespace WebApp\Modele\Repository\config;

interface TableQueryConfigInterface
{
    public function getTable(): string;

    /**
     * @return string[]
     */
    public function getSearchColumns(): array;

    /**
     * @return array<string, string> [clé_filtre => colonne_sql]
     */
    public function getAllowedFilters(): array;

    /**
     * @return array<string, string> [clé_tri => expression_sql_avec_{DIR}]
     */
    public function getSortExpressions(): array;

    public function getDefaultSort(): string;
}