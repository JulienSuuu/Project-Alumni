<?php

namespace WebApp\Modele\Repository\builder;

use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * Résultat paginé générique contenant une page d'entités ({@see Entity})
 * ainsi que les métadonnées de pagination héritées de {@see Paginated}.
 *
 * @template E of Entity
 */
readonly class PaginatedResult extends Paginated
{
    /**
     * @param list<E> $items Éléments de la page courante.
     * @param Pagination $pagination Métadonnées de pagination associées au résultat.
     */
    public function __construct(public array $items, Pagination $pagination)
    {
        parent::__construct($pagination);
    }
}
