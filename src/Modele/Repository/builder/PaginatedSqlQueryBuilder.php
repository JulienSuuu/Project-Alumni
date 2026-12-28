<?php

namespace WebApp\Modele\Repository\builder;

/**
 * Builder de requêtes SQL paginées étendant {@see SqlQueryBuilder} avec l'ajout
 * des clauses `LIMIT` et `OFFSET` à partir d'un objet {@see Pagination}.
 *
 * @extends SqlQueryBuilder<PaginatedSqlQueryBuilder>
 * @implements SqlQueryInterface
 */
final class PaginatedSqlQueryBuilder extends SqlQueryBuilder implements SqlQueryInterface
{
    /**
     * Paramètres de pagination actifs, ou `null` si la requête n'est pas paginée.
     */
    private ?Pagination $pagination = null;

    /**
     * Configure la pagination à appliquer lors de la compilation de la requête.
     *
     * @param Pagination $pagination Objet décrivant la taille de page, la page actuelle, et le décalage.
     *
     * @return self
     */
    public function paginate(Pagination $pagination): self
    {
        $this->pagination = $pagination;
        return $this;
    }

    /**
     * Retourne la configuration de pagination courante, si définie.
     *
     * @return Pagination|null
     */
    public function getPagination(): ?Pagination
    {
        return $this->pagination;
    }

    /**
     * Retourne le nombre maximum d'éléments par page (`LIMIT`).
     *
     * @return int|null
     */
    public function getLimit(): ?int
    {
        return $this->pagination?->perPage;
    }

    /**
     * Retourne le décalage de départ (`OFFSET`).
     *
     * @return int|null
     */
    public function getOffset(): ?int
    {
        return $this->pagination?->offset;
    }

    /**
     * Assemble la requête `SELECT` paginée (`LIMIT :limit OFFSET :offset` si une pagination est active)
     * ainsi que les paramètres nommés de la requête parente.
     *
     * @return array{0: string, 1: array<string, mixed>}
     */
    public function build(): array
    {
        [$sql, $params] = parent::build();

        if ($this->pagination !== null) {
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        return [$sql, $params];
    }

    /**
     * @return self
     */
    public function self(): self
    {
        return $this;
    }
}
