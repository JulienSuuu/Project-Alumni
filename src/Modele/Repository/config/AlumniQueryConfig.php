<?php

namespace WebApp\Modele\Repository\config;

readonly class AlumniQueryConfig implements TableQueryConfigInterface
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
     * @return array<string, string>
     */
    public function getAllowedFilters(): array
    {
        return [
            ...$this->config->getAllowedFilters(),
            'departements' => 'departements',
            'parcours' => 'parcours',
            'annees_obtention' => 'annees_obtention',
            'departements_liste' => 'departements_liste',
            'parcours_liste' => 'parcours_liste',
            'annees_obtention_liste' => 'annees_obtention_liste',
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
}