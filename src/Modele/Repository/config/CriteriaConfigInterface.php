<?php

namespace WebApp\Modele\Repository\config;

use WebApp\Modele\Repository\Filtering\FilterColumn;

interface CriteriaConfigInterface
{
    /**
     * @return list<string>
     */
    public function getAllowedOperatorsFor(string $key): array;

    /**
     * @return array<string, array{
     *     column: string,
     *     filters: list<class-string<FilterColumn>>,
     *     label?: string,
     *     type?: string,
     *     constraints?: array<string, mixed>,
     *     options?: mixed
     * }>
     */
    public function getFilterDefinitions(): array;
}