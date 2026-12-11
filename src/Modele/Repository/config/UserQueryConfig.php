<?php

namespace WebApp\Modele\Repository\config;

use WebApp\Modele\Repository\Filtering\Equals;
use WebApp\Modele\Repository\Filtering\FilterColumn;
use WebApp\Modele\Repository\Filtering\NotEquals;


class UserQueryConfig implements TableQueryConfigInterface
{
    public function getTable(): string
    {
        return 'utilisateur_data';
    }

    /**
     * @return string[]
     */
    public function getSearchColumns(): array
    {
        return ['id', 'nom', 'prenom', 'email'];
    }

    /**
     * @return array<string, array{column: string, filters: list<class-string<FilterColumn>>}>
     */
    public function getFilterDefinitions(): array
    {
        return [
            'id' => [
                'column' => 'id',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'nom' => [
                'column' => 'nom',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'prenom' => [
                'column' => 'prenom',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'email' => [
                'column' => 'email',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'role' => [
                'column' => 'roleutilisateur',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'etat' => [
                'column' => 'etatu',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'inactivite' => [
                'column' => 'derniereConnexion',
                'filters' => [NotEquals::class],
            ],
            'toArchive' => [
                'column' => 'a_archiver',
                'filters' => [Equals::class],
            ]
        ];
    }

    /**
     * @return array<string, string>
     */
    public function getSortExpressions(): array
    {
        return [
            'nom' => 'nom {DIR}, prenom {DIR}',
            'role' => 'roleutilisateur {DIR}, nom {DIR}',
            'inactivite' => 'derniereConnexion {DIR}',
            'id' => 'id {DIR}',
        ];
    }

    public function getDefaultSort(): string
    {
        return 'nom ASC';
    }
}