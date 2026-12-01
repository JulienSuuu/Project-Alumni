<?php

namespace WebApp\Modele\Repository\config;

class UserQueryConfig implements TableQueryConfigInterface
{
    public function getTable(): string
    {
        return 'utilisateur';
    }

    /**
     * @return string[]
     */
    public function getSearchColumns(): array
    {
        return ['id', 'nom', 'prenom', 'email'];
    }


    public function getAllowedFilters(): array
    {
        return [
            'nom' => 'nom',
            'prenom' => 'prenom',
            'id' => 'id',
            'role' => 'roleutilisateur',
            'etat' => 'etatu',
            'email' => 'email',
            'inactivite' => 'derniereConnexion',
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