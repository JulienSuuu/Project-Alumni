<?php

namespace WebApp\Modele\Repository\builder;

use WebApp\Modele\DataObject\entity\base\Entity;

/**
 * @template E of Entity
 */
readonly class PaginatedResult extends Paginated
{
    /**
     * @param E[] $items
     * @param Pagination $pagination
     */
    public function __construct(public array $items,Pagination $pagination)
    {
        parent::__construct($pagination);
    }

}