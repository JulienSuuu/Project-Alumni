<?php

namespace WebApp\Modele\Repository\base;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedLookupRepository;

/**
 * Repository abstrait combinant l'héritage à deux niveaux ({@see JoinableRepository})
 * et la pagination ({@see PaginatedRepositoryInterface}, {@see PaginatedTrait}).
 *
 * @template E of Entity
 * @implements PaginatedRepositoryInterface<E>
 * @extends JoinableRepository<E>
 */
abstract class PaginatedJoinableRepository extends JoinableRepository implements PaginatedRepositoryInterface
{

    /**
     * Fournit l'implémentation des méthodes de pagination.
     *
     * @use PaginatedTrait<E>
     */
    use PaginatedTrait;

    /**
     * Initialise le repository avec le dépôt de recherche/pagination.
     *
     * @param PaginatedLookupRepository $repository Dépôt utilisé pour résoudre les pages et comptages.
     */
    public function __construct(
        PaginatedLookupRepository $repository,
    ) {
        $this->initPagination($repository);
    }
}
