<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\traits;

use WebApp\Modele\DataObject\enum\EtatPublication;

trait ForbiddenEtatTraits
{

    /**
     * @param array<string, array<string, mixed>> $whereCriteria
     * @param list<EtatPublication> $forbiddenEtats
     * @return array<string, array<string, mixed>>
     */
    protected function applyForbiddenEtatsPublication(array $whereCriteria, array $forbiddenEtats): array
    {
        if ($forbiddenEtats === []) {
            return $whereCriteria;
        }

        $forbiddenLower = array_map(
            static fn(EtatPublication $e): string => strtolower($e->value),
            $forbiddenEtats,
        );

        foreach (['equals', 'not_equals'] as $operator) {
            if (!isset($whereCriteria[$operator]['etatpublication'])) {
                continue;
            }

            $whereCriteria = $this->filterForbiddenEtatPublicationValues($whereCriteria, $operator, $forbiddenLower);
        }

        return $whereCriteria;
    }

    /**
     * @param array<string, array<string, mixed>> $whereCriteria
     * @param list<string> $forbiddenLower
     * @return array<string, array<string, mixed>>
     */
    private function filterForbiddenEtatPublicationValues(
        array $whereCriteria,
        string $operator,
        array $forbiddenLower,
    ): array {
        $raw = $whereCriteria[$operator]['etatpublication'];
        $values = is_array($raw) ? $raw : [$raw];

        $allowed = array_values(array_filter(
            $values,
            static fn(mixed $val): bool => is_scalar($val)
                && !in_array(strtolower(trim((string) $val)), $forbiddenLower, true),
        ));

        if ($allowed === []) {
            unset($whereCriteria[$operator]['etatpublication']);
            if ($whereCriteria[$operator] === []) {
                unset($whereCriteria[$operator]);
            }
        } else {
            $whereCriteria[$operator]['etatpublication'] = is_array($raw) ? $allowed : $allowed[0];
        }

        return $whereCriteria;
    }

}