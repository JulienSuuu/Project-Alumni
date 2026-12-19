<?php

namespace WebApp\Modele\Repository\config;

use WebApp\Modele\Repository\Filtering\Any;
use WebApp\Modele\Repository\Filtering\Equals;
use WebApp\Modele\Repository\Filtering\FilterColumn;
use WebApp\Modele\Repository\Filtering\NotEquals;

readonly class AlumniQueryConfig implements TableQueryConfigInterface, PaginatedConfigInterface
{
    public function __construct(private UserQueryConfig $config = new UserQueryConfig())
    {
    }

    public function getTable(): string
    {
        return 'alumni_avec_departements';
    }

    /**
     * @return string[]
     */
    public function getSearchColumns(): array
    {
        return [
            ...$this->config->getSearchColumns(),
            'departements',
            'parcours',
            'annees_obtention',
        ];
    }

    /**
     * @return array<string, array{column: string, filters: list<class-string<FilterColumn>>}>
     */
    public function getFilterDefinitions(): array
    {
        return [
            ...$this->config->getFilterDefinitions(),
            'departements' => [
                'column' => 'departements',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'parcours' => [
                'column' => 'parcours',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'annees_obtention' => [
                'column' => 'annees_obtention',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'departements_liste' => [
                'column' => 'departements_liste',
                'filters' => [Any::class],
            ],
            'parcours_liste' => [
                'column' => 'parcours_liste',
                'filters' => [Any::class],
            ],
            'annees_obtention_liste' => [
                'column' => 'annees_obtention_liste',
                'filters' => [Any::class],
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function getSortExpressions(): array
    {
        return [
            ...$this->config->getSortExpressions(),
            'departements' => 'departements {DIR}, nom {DIR}',
            'parcours' => 'parcours {DIR}, nom {DIR}',
            'annees_obtention' => 'annees_obtention {DIR}, nom {DIR}',
        ];
    }

    public function getDefaultSort(): string
    {
        return $this->config->getDefaultSort();
    }

    public function getPerPageConfig(): array
    {
        return $this->config->getPerPageConfig();
    }

    public function getMinPerPageConfig(): int {
        return $this->config->getMinPerPageConfig();
    }

    public function getMaxPerPageConfig(): int {
        return $this->config->getMaxPerPageConfig();
    }
}