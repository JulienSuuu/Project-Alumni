<?php

namespace WebApp\Modele\Repository\base;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\builder\PaginatedResult;
use WebApp\Modele\Repository\builder\Pagination;

/**
 * @template E of Entity
 */
interface PaginatedRepositoryInterface
{
    /**
     * @param array<string, mixed> $filters
     * @param array<string, array<string, mixed>> $where
     * @return PaginatedResult<E>
     */
    public function getPage(
        int $page,
        int $parPage = 10,
        array $filters = [],
        array $where = [],
        ?string $sortKey = null,
        ?string $direction = null,
    ): PaginatedResult;

    /**
     * @param array<string, array<string, mixed>> $where
     * @param array<string, mixed> $filters
     */
    public function getTotal(
        array $where = [],
        array $filters = [],
    ): int;
}