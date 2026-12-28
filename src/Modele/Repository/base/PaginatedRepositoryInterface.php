<?php

namespace WebApp\Modele\Repository\base;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\builder\PaginatedResult;
use WebApp\Modele\Repository\builder\Pagination;

/**
 * Contrat des dépôts exposant une consultation paginée et un comptage filtré d'entités.
 *
 * @template E of Entity
 */
interface PaginatedRepositoryInterface
{
    /**
     * Récupère une page d'entités selon des filtres, des conditions `WHERE` et un tri optionnel.
     *
     * @param int $page Numéro de page demandé (indexé à partir de `1`).
     * @param int $parPage Nombre maximal d'éléments par page (par défaut `10`).
     * @param array<string, mixed> $filters Filtres simples appliqués à la requête (ex.la recherche).
     * @param array<string, array<string, mixed>> $where Conditions `WHERE` structurées par opérateur/champ/valeurs.
     * @param string|null $sortKey Clé de tri cible, ou `null` pour conserver l'ordre par défaut.
     * @param string|null $direction Direction de tri (`'ASC'` ou `'DESC'`), ou `null` pour la valeur par défaut.
     *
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
     * Calcule le nombre total d'entités correspondant aux conditions et filtres fournis.
     *
     * @param array<string, mixed> $filters Filtres simples appliqués à la requête (ex.la recherche).
     * @param array<string, array<string, mixed>> $where Conditions `WHERE` structurées par opérateur/champ/valeurs.
     * @return int
     */
    public function getTotal(
        array $where = [],
        array $filters = [],
    ): int;
}
