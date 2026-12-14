<?php

namespace WebApp\Services\publication;

use WebApp\Attributes\component\Service;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Factory\ButtonFactory;
use WebApp\Factory\FallBackFactory;
use WebApp\Factory\ViewFactory;
use WebApp\Factory\WhereClauseFactory;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\EventListResultat;
use WebApp\Modele\Repository\publication\EvenementRepository;

#[Service]
readonly class EventListService
{


    public function __construct(
        private FallBackFactory             $fallBackFactory,
        private ButtonFactory               $buttonFactory,
        private WhereClauseFactory          $whereClauseFactory,
        private EvenementRepository $evenementRepository,
        private ViewFactory $viewFactory
    )
    {}

    /**
     * @throws DataNotFoundException
     * @throws ForbiddenException
     * @throws \DateMalformedStringException
     */
    public function recupererListe(
        int $page,
        int $parPage,
        array $filters,
        string $sort = 'titre',
        ?string $direction = 'ASC',
        array $whereCriteria = [],
        ?Role $role = null,
        ?string $currentUserId = null,
    ): EventListResultat {
        $pageActuelle = max(1, $page);
        $parPageNormalise = max(1, $parPage);
        $sortKey = $sort !== '' ? $sort : 'titre';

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
            $effectiveWhereCriteria = $this->whereClauseFactory->getClauseUserEventList(
                id: $currentUserId,
                whereClause: $whereCriteria,
            );
        } elseif ($effectiveWhereCriteria !== []) {
            $effectiveWhereCriteria['not_equals']['id'] ??= [];
        }

        $fallback = $this->fallBackFactory->createFallBackForEventList($role);
        $button = $this->buttonFactory->createReturnButtonForEventList($role, $queryParams);

        $evenements = $this->evenementRepository->getPage(
            page: $pageActuelle,
            parPage: $parPageNormalise,
            filters: $normalizedFilters,
            where: $effectiveWhereCriteria,
            sortKey: $sortKey,
            direction: $direction,
        );

        $totalEvenements = $this->evenementRepository->getTotal(
            where: $effectiveWhereCriteria,
            filters: $normalizedFilters,
        );

        $totalPages = max(1, (int) ceil($totalEvenements / $parPageNormalise));

        $view = $this->viewFactory->createViewForEventList($role);

        return EventListResultat::create(
            view: $view,
            title: 'Liste des évènements',
            evenements: $evenements,
            totalEvenements: $totalEvenements,
            pageActuelle: $pageActuelle,
            totalPages: $totalPages,
            whereCriteria: $effectiveWhereCriteria,
            fallback: $fallback,
            button: $button,
        );
    }
}