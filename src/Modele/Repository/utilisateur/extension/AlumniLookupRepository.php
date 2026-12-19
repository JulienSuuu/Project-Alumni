<?php

namespace WebApp\Modele\Repository\utilisateur\extension;

use PDO;
use WebApp\Attributes\component\Repository;
use WebApp\Attributes\Inject;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AlumniData;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\AArchiverRepository;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;
use WebApp\Modele\Repository\builder\PaginatedSqlQueryBuilder;
use WebApp\Modele\Repository\builder\Pagination;
use WebApp\Modele\Repository\builder\UserPaginatedResult;
use WebApp\Modele\Repository\config\AlumniQueryConfig;
use WebApp\Modele\Repository\config\PaginatedConfigInterface;
use WebApp\Modele\Repository\config\TableQueryConfigInterface;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedLookupRepository;
use WebApp\Modele\Repository\utilisateur\extension\base\PaginatedUserLookupInterface;

#[Repository]
class AlumniLookupRepository extends PaginatedLookupRepository implements PaginatedUserLookupInterface
{

    public function __construct(
        private AlumniQueryConfig $config,
        #[Inject(AlumniParcoursRepository::class)] private AlumniParcoursInjectorInterface $injector,
        #[Inject(AArchiverRepository::class)] private AArchiverInjectorInterface $AArchiverInjector
    )
    {}

    /**
     * @param int $page
     * @param int $parPage
     * @param array $filters
     * @param array $where
     * @param string|null $sortKey
     * @param string|null $direction
     * @return UserPaginatedResult<AlumniData>
     */
    public function getPage(int $page, int $parPage = 10, array $filters = [], array $where = [], ?string $sortKey = null, ?string $direction = null,): UserPaginatedResult
    {
        $safeFilters = $filters;
        unset($safeFilters['role']);
        $parPage = $this->getMaxPage($this->config, $parPage);
        $paginated = new PaginatedSqlQueryBuilder()
            ->paginate(new Pagination($page, $parPage))
            ->fromConfig(
                config: $this->config,
                filters: $safeFilters,
                sortKey: $sortKey,
                direction: $direction,
                whereCriteria: $where
            );

        $stmt = $this->executePageQuery($paginated, $paginated);
        $injector = $this->injector;
        $toArchiveInjector = $this->AArchiverInjector;
        return new UserPaginatedResult(array_map(
            static fn(array $element): AlumniData => new AlumniData($element, $injector,$toArchiveInjector),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        ), $paginated->getPagination());
    }

    public function getTotal(array $where = [], array $filters = [],): int
    {
        $safeFilters = $filters;
        unset($safeFilters['role']);

        $queryBuilder = new PaginatedSqlQueryBuilder()
            ->fromConfig(
                config: $this->config,
                filters: $safeFilters,
                whereCriteria: $where,
            );

        return $this->executeCountQuery($queryBuilder);
    }

    public function support(?Role $role, string $key): bool
    {
        return ($role === Role::Departement || $role === Role::PREA || $role === Role::AdminSystem) && $key === 'alumni';
    }

    public function getConfig(): PaginatedConfigInterface&TableQueryConfigInterface
    {
        return $this->config;
    }
}