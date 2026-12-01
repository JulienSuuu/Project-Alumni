<?php

namespace WebApp\Modele\Repository\builder;

final class PaginatedSqlQueryBuilder extends SqlQueryBuilder implements SqlQueryInterface
{
    private ?Pagination $pagination = null;

    public function paginate(Pagination $pagination): self
    {
        $this->pagination = $pagination;
        return $this;
    }

    public function getPagination(): ?Pagination
    {
        return $this->pagination;
    }

    public function getLimit(): ?int {
        return $this->pagination?->perPage;
    }

    public function getOffset(): ?int {
        return $this->pagination?->offset;
    }

    /**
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
     * @return PaginatedSqlQueryBuilder
     */
    public function self(): self {
        return $this;
    }
}