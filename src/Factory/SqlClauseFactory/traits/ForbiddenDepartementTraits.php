<?php

namespace WebApp\Factory\SqlClauseFactory\traits;

/**
 * Trait utilitaire fournissant des règles d'assainissement sur les critères `WHERE`
 * liés aux départements interdits ou exclus.
 *
 * Utilisé par les sanitizers de clauses SQL afin d'empêcher qu'un filtre `not_equals`
 * n'exclue le département autorisé de l'utilisateur courant.
 */
trait ForbiddenDepartementTraits
{
    /**
     * Supprime des clauses `not_equals` toute exclusion visant le département autorisé.
     *
     * Compare les valeurs de manière insensible à la casse et aux espaces superflus,
     * puis nettoie les entrées vides résultantes. Ne modifie pas les autres opérateurs
     * (ex. `equals`, `in`, `exists`).
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères `WHERE` structurés par opérateur et champ.
     * @param string|int|null $allowedDepartement Identifiant ou nom du département autorisé, ou `null` si non contraint.
     * @param string $filterKey Clé de champ ciblée dans `not_equals` (par défaut `'nom_departement'`).
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` nettoyés de l'exclusion du département autorisé.
     */
    protected function applyAllowedDepartement(
        array $whereCriteria,
        string|int|null $allowedDepartement,
        string $filterKey = 'nom_departement',
    ): array {
        if ($allowedDepartement === null || trim((string) $allowedDepartement) === '') {
            return $whereCriteria;
        }

        $expected = strtolower(trim((string) $allowedDepartement));

        if (isset($whereCriteria['not_equals'][$filterKey])) {
            $rawNotEq = $whereCriteria['not_equals'][$filterKey];
            $valuesNotEq = is_array($rawNotEq) ? $rawNotEq : [$rawNotEq];

            $keptNotEq = array_values(array_filter(
                $valuesNotEq,
                static fn(mixed $val): bool => is_scalar($val)
                    && strtolower(trim((string) $val)) !== $expected,
            ));

            if ($keptNotEq === []) {
                unset($whereCriteria['not_equals'][$filterKey]);
                if ($whereCriteria['not_equals'] === []) {
                    unset($whereCriteria['not_equals']);
                }
            } else {
                $whereCriteria['not_equals'][$filterKey] = is_array($rawNotEq) ? $keptNotEq : $keptNotEq[0];
            }
        }

        return $whereCriteria;
    }
}
