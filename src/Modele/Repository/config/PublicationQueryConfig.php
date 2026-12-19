<?php

namespace WebApp\Modele\Repository\config;

use WebApp\Modele\Repository\Filtering\Between;
use WebApp\Modele\Repository\Filtering\Equals;
use WebApp\Modele\Repository\Filtering\FilterColumn;
use WebApp\Modele\Repository\Filtering\Inferior;
use WebApp\Modele\Repository\Filtering\NotEquals;
use WebApp\Modele\Repository\Filtering\Superior;


abstract class PublicationQueryConfig implements TableQueryConfigInterface, PaginatedConfigInterface
{

    /**
     * @return string[]
     */
    public function getSearchColumns(): array
    {
        return ['titrepublication', 'auteurpublication', 'datedebut','datefin','datepublication'];
    }

    /**
     * @return array<string, array{column: string, filters: list<class-string<FilterColumn>>}>
     */
    public function getFilterDefinitions(): array
    {
        return [
            'titrepublication' => [
                'column' => 'titrepublication',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'auteurpublication' => [
               'column' => 'idauteur',
            ],
            'datedebut' => [
                'column' => 'datedebut',
                'filters' => [Equals::class, NotEquals::class, Inferior::class, Superior::class, Between::class],
            ],
            'datefin' => [
                'column' => 'datefin',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'datepublication' => [
                'column' => 'datepublication',
                'filters' => [Equals::class, NotEquals::class],
            ]
        ];
    }

    /**
     * @return array<string, string>
     */
    public function getSortExpressions(): array
    {
        return [
            'titre' => 'titrepublication {DIR}, datedebut {DIR}',
            'auteur' => 'auteur {DIR}, datedebut {DIR}',
            'datefin' => 'derniereConnexion {DIR}, datedebut {DIR}',
            'id' => 'id {DIR}, datedebut {DIR}',
        ];
    }

    public function getDefaultSort(): string
    {
        return 'datedebut ASC';
    }

    public function getMaxPerPageConfig(): int
    {
        return 24;
    }

    public function getMinPerPageConfig(): int {
        return 6;
    }

    public function getPerPageConfig() :array
    {
        return [$this->getMinPerPageConfig(), 12, $this->getMaxPerPageConfig()];
    }
}