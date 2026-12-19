<?php

namespace WebApp\Modele\Repository\builder;

use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;

/**
 * @template U of UtilisateurData
 */
readonly class UserPaginatedResult extends Paginated
{
    /**
     * @param U[] $users
     * @param Pagination $pagination
     */
    public function __construct(public array $users, Pagination $pagination)
    {
        parent::__construct($pagination);
    }
}