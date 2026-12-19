<?php

namespace WebApp\Modele\Repository\base;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedLookupRepository;

/**
 * @template E of Entity
 * @template-implements PaginatedRepositoryInterface<E>
 * @template-extends JoinableRepository<E>
 */
abstract class PaginatedJoinableRepository extends JoinableRepository implements PaginatedRepositoryInterface
{
    /**
     * @use PaginatedTrait<E>
     */
    use PaginatedTrait;

    public function __construct(
        PaginatedLookupRepository $repository,
    ) {
        $this->initPagination($repository);
    }
}
