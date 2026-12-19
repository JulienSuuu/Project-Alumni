<?php

namespace WebApp\Modele\Repository\utilisateur\extension\base;

use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\builder\Pagination;
use WebApp\Modele\Repository\builder\UserPaginatedResult;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;

/**
 * @template U of UtilisateurData
 */
interface PaginatedUserLookupInterface
{
    /**
     * @param array<string, mixed> $filters
     * @param array<string, array<string, mixed>> $where
     * @return UserPaginatedResult<U>
     */
    public function getPage(
        int $page,
        int $parPage = 10,
        array $filters = [],
        array $where = [],
        ?string $sortKey = null,
        ?string $direction = null,
    ): UserPaginatedResult;

    /**
     * @param array<string, array<string, mixed>> $where
     * @param array<string, mixed> $filters
     */
    public function getTotal(
        array $where = [],
        array $filters = [],
    ): int;

    public function support(?Role $role, string $key): bool;

    public function getConfig() : PaginatedConfigInterface&TableQueryConfigInterface;
}