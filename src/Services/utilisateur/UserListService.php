<?php

namespace WebApp\Services\utilisateur;

use WebApp\Attributes\component\Service;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Factory\ButtonFactory;
use WebApp\Factory\FallBackFactory;
use WebApp\Factory\UserLookupRepositoryFactory;
use WebApp\Factory\ViewFactory;
use WebApp\Factory\WhereClauseFactory;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\UserListResultat;

#[Service]
readonly class UserListService
{
    public function __construct(
        private FallBackFactory             $fallBackFactory,
        private ButtonFactory               $buttonFactory,
        private WhereClauseFactory          $whereClauseFactory,
        private UserLookupRepositoryFactory $userLookupRepositoryFactory,
        private ViewFactory $viewFactory
    ) {}

    /**
     * @param array<string, mixed> $filters
     * @param array<string, array<string, mixed>> $whereCriteria
     * @throws ForbiddenException
     * @throws DataNotFoundException
     */
    public function recupererListe(
        int $page,
        int $parPage,
        array $filters,
        string $sort = 'nom',
        ?string $direction = 'ASC',
        array $whereCriteria = [],
        ?Role $role = null,
        ?string $currentUserId = null,
        ?string $list_target = null,
    ): UserListResultat {
        $pageActuelle = max(1, $page);
        $parPageNormalise = max(1, $parPage);
        $sortKey = $sort !== '' ? $sort : 'nom';

        $normalizedFilters = [
            'recherche' => isset($filters['recherche']) && trim((string) $filters['recherche']) !== ''
                ? trim((string) $filters['recherche'])
                : null,
            ...$filters,
        ];

        $effectiveWhereCriteria = $whereCriteria;

        $queryParams = array_filter([
            ...$normalizedFilters,
            'where' => $effectiveWhereCriteria !== [] ? $effectiveWhereCriteria : null,
            'tri' => $sortKey,
            'direction' => $direction,
            'page' => $pageActuelle,
            'parPage' => $parPageNormalise,
        ], static fn (mixed $value): bool => $value !== null && $value !== '' && $value !== []);

        if ($currentUserId !== null && $currentUserId !== '') {
            $effectiveWhereCriteria = $this->whereClauseFactory->getClauseUserListForUser(
                id: $currentUserId,
                whereClause: $whereCriteria,
            );
        } elseif ($effectiveWhereCriteria !== []) {
            $effectiveWhereCriteria['not_equals']['id'] ??= [];
        }

        $fallback = $this->fallBackFactory->createFallBackForUserList($role);
        $button = $this->buttonFactory->createReturnButtonForUserList($role, $queryParams);

        $lookupKey = $role === Role::Departement || $list_target === 'alumni' ? 'alumni' : 'user';
        $repository = $this->userLookupRepositoryFactory->forRole($role, $lookupKey);

        $utilisateurs = $repository->getPage(
            page: $pageActuelle,
            parPage: $parPageNormalise,
            filters: $normalizedFilters,
            where: $effectiveWhereCriteria,
            sortKey: $sortKey,
            direction: $direction,
        );

        $totalUtilisateurs = $repository->getTotal(
            where: $effectiveWhereCriteria,
            filters: $normalizedFilters,
        );

        $totalPages = max(1, (int) ceil($totalUtilisateurs / $parPageNormalise));

        [$view,$title] = $this->viewFactory->createViewForUserList($role);

        return UserListResultat::create(
            view: $view,
            title: $title,
            utilisateurs: $utilisateurs,
            totalUtilisateurs: $totalUtilisateurs,
            pageActuelle: $pageActuelle,
            totalPages: $totalPages,
            filters: $normalizedFilters,
            whereCriteria: $effectiveWhereCriteria,
            fallback: $fallback,
            button: $button,
        );
    }
}