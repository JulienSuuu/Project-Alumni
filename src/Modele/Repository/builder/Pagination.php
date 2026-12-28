<?php

namespace WebApp\Modele\Repository\builder;

/**
 * Objet valeur immuable représentant les paramètres de pagination
 * et calculant automatiquement le décalage SQL (`OFFSET`).
 */
final readonly class Pagination
{
    /**
     * Numéro de page courant (borné à `1` minimum).
     */
    public int $page;
    /**
     * Nombre maximum d'éléments par page (`LIMIT`, borné à `1` minimum).
     */
    public int $perPage;
    /**
     * Décalage de départ (`OFFSET`) calculé à partir de `$page` et `$perPage`.
     */
    public int $offset;
    /**
     * @param int $page Numéro de page souhaité (par défaut `1`).
     * @param int $perPage Taille de page souhaitée (par défaut `10`).
     */
    public function __construct(int $page = 1, int $perPage = 10)
    {
        $this->page = max(1, $page);
        $this->perPage = max(1, $perPage);
        $this->offset = ($this->page - 1) * $this->perPage;
    }
}
