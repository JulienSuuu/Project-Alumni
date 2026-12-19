<?php

namespace WebApp\Modele\Repository\config;

use WebApp\Modele\Repository\Filtering\Between;
use WebApp\Modele\Repository\Filtering\Equals;
use WebApp\Modele\Repository\Filtering\FilterColumn;
use WebApp\Modele\Repository\Filtering\Inferior;
use WebApp\Modele\Repository\Filtering\NotBetween;
use WebApp\Modele\Repository\Filtering\NotEquals;
use WebApp\Modele\Repository\Filtering\Superior;

final readonly class CandidatureQueryConfig implements TableQueryConfigInterface, CriteriaConfigInterface, PaginatedConfigInterface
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
     * @return array<string, array{column: string, filters: list<class-string<FilterColumn>>}>
     */
    public function getFilterDefinitions(): array
    {
        return [
            'id' => [
                'column' => 'id',
                'filters' => [Equals::class, NotEquals::class, Inferior::class, Superior::class, Between::class, NotBetween::class],
            ],
            'nom_candidat' => [
                'column' => 'nomcandidat',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'prenom_candidat' => [
                'column' => 'prenomcandidat',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'email_candidat' => [
                'column' => 'emailcandidat',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'date_naissance_candidat' => [
                'column' => 'datenaissancecandidat',
                'filters' => [Equals::class, NotEquals::class, Inferior::class, Superior::class, Between::class, NotBetween::class],
            ],
            'annee_obtention' => [
                'column' => 'anneeobtentiondiplome',
                'filters' => [Equals::class, NotEquals::class, Inferior::class, Superior::class, Between::class, NotBetween::class],
            ],
            'num_etudiant_candidat' => [
                'column' => 'numetudiantcandidat',
                'filters' => [Equals::class, NotEquals::class, Inferior::class, Superior::class, Between::class, NotBetween::class],
            ],
            'diplome_candidat' => [
                'column' => 'diplomecandidat',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'parcours_candidat' => [
                'column' => 'parcourscandidat',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'nom_departement' => [
                'column' => 'nomdepartement',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'etat' => [
                'column' => 'etat',
                'filters' => [Equals::class, NotEquals::class],
            ],
            'date_depot' => [
                'column' => 'datedepot',
                'filters' => [Equals::class, NotEquals::class, Inferior::class, Superior::class, Between::class, NotBetween::class],
            ],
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


    /**
     * @return list<string>
     */
    public function getAllowedOperatorsFor(string $key): array
    {
        $definition = $this->getFilterDefinitions()[$key] ?? null;
        if ($definition === null) {
            return [];
        }

        $operators = [];
        foreach ($definition['filters'] as $filterClass) {
            $operators[] = $filterClass::getOperator();
        }

        return $operators;
    }

    public function getPerPageConfig(): array
    {
        return [$this->getMinPerPageConfig(), 25, $this->getMaxPerPageConfig()];
    }

    public function getMinPerPageConfig(): int{return 10;}

    public function getMaxPerPageConfig(): int{return 50;}
}