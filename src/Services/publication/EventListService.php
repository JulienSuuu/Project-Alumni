<?php

namespace WebApp\Services\publication;

use DateMalformedStringException;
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
        private FallBackFactory     $fallBackFactory,
        private ButtonFactory       $buttonFactory,
        private WhereClauseFactory  $whereClauseFactory,
        private EvenementRepository $evenementRepository,
        private ViewFactory         $viewFactory
    ) {}

    /**
     * @param array<string, mixed> $filters
     * @param array<string, array<string, mixed>> $whereCriteria
     * @throws DataNotFoundException
     * @throws ForbiddenException
     * @throws DateMalformedStringException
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
        $parPageDemande = max(1, $parPage);
        $sortKey = $sort !== '' ? $sort : 'titre';

        $normalizedFilters = [
            'recherche' => isset($filters['recherche']) && trim((string) $filters['recherche']) !== ''
                ? trim((string) $filters['recherche'])
                : null,
            ...$filters,
        ];

        $effectiveWhereCriteria = $whereCriteria;

        if ($currentUserId !== null && $currentUserId !== '') {
            $effectiveWhereCriteria = $this->whereClauseFactory->getClauseUserEventList(
                id: $currentUserId,
                whereClause: $whereCriteria,
            );
        } elseif ($effectiveWhereCriteria !== []) {
            $effectiveWhereCriteria['not_equals']['id'] ??= [];
        }

        $pageResult = $this->evenementRepository->getPage(
            page: $pageActuelle,
            parPage: $parPageDemande,
            filters: $normalizedFilters,
            where: $effectiveWhereCriteria,
            sortKey: $sortKey,
            direction: $direction,
        );

        $parPageEffectif = max(1, $pageResult->perPage());
        $pageEffective = max(1, $pageResult->page());

        $queryParams = array_filter([
            ...$normalizedFilters,
            'where' => $effectiveWhereCriteria !== [] ? $effectiveWhereCriteria : null,
            'tri' => $sortKey,
            'direction' => $direction,
            'page' => $pageEffective,
            'parPage' => $parPageEffectif,
        ], static fn (mixed $value): bool => $value !== null && $value !== '' && $value !== []);

        $fallback = $this->fallBackFactory->createFallBackForEventList($role);
        $button = $this->buttonFactory->createReturnButtonForEventList($role, $queryParams);

        $totalEvenements = $this->evenementRepository->getTotal(
            where: $effectiveWhereCriteria,
            filters: $normalizedFilters,
        );

        $totalPages = max(1, (int) ceil($totalEvenements / $parPageEffectif));

        $view = $this->viewFactory->createViewForEventList($role);

        return EventListResultat::create(
            view: $view,
            title: 'Liste des évènements',
            evenements: $pageResult->items,
            totalEvenements: $totalEvenements,
            pageActuelle: $pageEffective,
            parPage: $parPageEffectif,
            totalPages: $totalPages,
            whereCriteria: $effectiveWhereCriteria,
            fallback: $fallback,
            button: $button,
        );
    }
}
