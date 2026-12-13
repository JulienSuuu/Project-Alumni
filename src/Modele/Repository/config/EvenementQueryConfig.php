<?php

namespace WebApp\Modele\Repository\config;

class EvenementQueryConfig implements TableQueryConfigInterface
{

    public function getTable(): string
    {
        return "";
    }

    public function getSearchColumns(): array
    {
        return [];
    }

    public function getFilterDefinitions(): array
    {
        return [];
    }

    public function getSortExpressions(): array
    {
        return [];
    }

    public function getDefaultSort(): string
    {
        return "";
    }
}