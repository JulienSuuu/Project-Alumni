<?php

namespace WebApp\Modele\Repository\config;

final readonly class CandidatureQueryConfig implements TableQueryConfigInterface
{
    public function getTable(): string
    {
        return 'candidaturesavecdepartement';
    }

    /**
     * @return string[]
     */
    public function getSearchColumns(): array
    {
        return [
            'nomcandidat',
            'prenomcandidat',
            'emailcandidat',
            'CAST(numetudiantcandidat AS TEXT)',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function getAllowedFilters(): array
    {
        return [
            'nomdepartement' => 'nomdepartement',
            'etat' => 'etat',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function getSortExpressions(): array
    {
        return [
            'candidat' => 'LOWER(prenomcandidat) {DIR}, LOWER(nomcandidat) {DIR}',
            'cursus' => 'LOWER(diplomecandidat) {DIR}, LOWER(parcourscandidat) {DIR}, anneeobtentiondiplome {DIR}',
            'statut' => 'etat {DIR}, datedepot DESC',
        ];
    }

    public function getDefaultSort(): string
    {
        return 'datedepot {DIR}, id {DIR}';
    }
}