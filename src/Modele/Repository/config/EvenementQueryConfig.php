<?php

namespace WebApp\Modele\Repository\config;

use WebApp\Modele\Repository\Filtering\Any;
use WebApp\Modele\Repository\Filtering\Between;
use WebApp\Modele\Repository\Filtering\Equals;
use WebApp\Modele\Repository\Filtering\FilterColumn;
use WebApp\Modele\Repository\Filtering\Inferior;
use WebApp\Modele\Repository\Filtering\NotBetween;
use WebApp\Modele\Repository\Filtering\NotEquals;
use WebApp\Modele\Repository\Filtering\Superior;



    final class EvenementQueryConfig extends PublicationQueryConfig implements TableQueryConfigInterface
    {
        public function getTable(): string
        {
            return 'evenements';
        }

        /**
         * @return string[]
         */
        public function getSearchColumns(): array
        {
            return parent::getSearchColumns() + [
                    'typeevenement',
                    'heuredebut',
                    'heurefin',
                ];
        }

        /**
         * @return array<string, array{column: string, filters: list<class-string<FilterColumn>>}>
         */
        public function getFilterDefinitions(): array
        {
            return parent::getFilterDefinitions() + [
                    'id' => [
                        'column' => 'idevenement',
                        'filters' => [Equals::class, NotEquals::class],
                    ],
                    'typeevenement' => [
                        'column' => 'typeevenement',
                        'filters' => [Equals::class, NotEquals::class],
                    ],
                    'heuredebut' => [
                        'column' => 'heuredebut',
                        'filters' => [Equals::class, NotEquals::class],
                    ],
                    'heurefin' => [
                        'column' => 'heurefin',
                        'filters' => [Equals::class, NotEquals::class],
                    ],
                    'departements' => [
                        'column' => 'cde.nomdepartement',
                        'filters' => [Any::class],
                    ]
                ];
        }

        /**
         * @return array<string, string>
         */
        public function getSortExpressions(): array
        {
            return [
                'typeevenement' => 'typeevenement {DIR}, datedebut {DIR}',
                'heuredebut' => 'heuredebut {DIR},datedebut {DIR}',
                'heurefin' => 'heurefin {DIR},datedebut {DIR}',
            ];
        }

        public function getDefaultSort(): string
        {
            return "";
        }
    }
