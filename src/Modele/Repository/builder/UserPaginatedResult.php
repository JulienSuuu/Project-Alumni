<?php

namespace WebApp\Modele\Repository\builder;

use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;

/**
 * Résultat paginé spécialisé contenant une page d'objets {@see UtilisateurData}
 * ainsi que les métadonnées de pagination héritées de {@see Paginated}.
 *
 * @template U of UtilisateurData
 */
readonly class UserPaginatedResult extends Paginated
{
    /**
     * @param list<U> $users Éléments utilisateur de la page courante.
     * @param Pagination $pagination Métadonnées de pagination associées au résultat.
     */
    public function __construct(public array $users, Pagination $pagination)
    {
        parent::__construct($pagination);
    }
}
