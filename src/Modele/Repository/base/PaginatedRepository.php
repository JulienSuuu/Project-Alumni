<?php

namespace WebApp\Modele\Repository\base;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedLookupRepository;

/**
 * Repository abstrait combinant la persistance de base ({@see Repository}) et la
 * pagination  ({@see PaginatedRepositoryInterface}, {@see PaginatedTrait}).
 *
 * @template E of Entity
 * @implements PaginatedRepositoryInterface<E>
 * @extends Repository<E>
 */
abstract class PaginatedRepository extends Repository implements PaginatedRepositoryInterface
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
