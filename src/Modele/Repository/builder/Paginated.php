<?php

namespace WebApp\Modele\Repository\builder;

/**
 * Base immuable mutualisant l'accès aux métadonnées de pagination ({@see Pagination})
 */
readonly abstract class Paginated
{
    /**
     * @param Pagination $pagination Objet de pagination encapsulé.
     */
    public function __construct(private Pagination $pagination)
    {
    }

    /**
     * Retourne le numéro de page courant.
     *
     * @return int
     */
    public function page(): int
    {
        return $this->pagination->page;
    }

    /**
     * Retourne le nombre d'éléments par page (`LIMIT`).
     *
     * @return int
     */
    public function perPage(): int
    {
        return $this->pagination->perPage;
    }

    /**
     * Retourne le décalage de départ (`OFFSET`).
     *
     * @return int
     */
    public function offset(): int
    {
        return $this->pagination->offset;
    }
}
