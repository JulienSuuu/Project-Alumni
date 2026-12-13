<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\traits;

trait ForbiddenDepartementTraits
{
    /**
     * Force le filtrage sur le seul département autorisé.
     *
     * @param array<string, array<string, mixed>> $whereCriteria
     * @return array<string, array<string, mixed>>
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