<?php

namespace WebApp\Modele\Repository\utilisateur\extension\base;

use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Modele\DataObject\enum\Role;

interface PaginatedUserLookupInterface
{
    /**
     * @param array<string, mixed> $filters
     * @param array<string, array<string, mixed>> $where
     * @return UtilisateurData[]
     */
    public function getPage(
        int $page,
        int $parPage = 10,
        array $filters = [],
        array $where = [],
        ?string $sortKey = null,
        ?string $direction = null,
    ): array;

    /**
     * @param array<string, array<string, mixed>> $where
     * @param array<string, mixed> $filters
     */
    public function getTotal(
        array $where = [],
        array $filters = [],
    ): int;

    public function support(?Role $role, string $key): bool;
}