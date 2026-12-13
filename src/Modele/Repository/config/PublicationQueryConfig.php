<?php

namespace WebApp\Modele\Repository\config;

use WebApp\Modele\Repository\Filtering\Equals;
use WebApp\Modele\Repository\Filtering\FilterColumn;
use WebApp\Modele\Repository\Filtering\NotEquals;


abstract class PublicationQueryConfig implements TableQueryConfigInterface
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
            'titre' => [
                'column' => 'titrepublication',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'auteur' => [
               'column' => 'auteurpublication',
            ],
            'datedebut' => [
                'column' => 'datedebut',
                'filters' => [Equals::class, NotEquals::class],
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
}