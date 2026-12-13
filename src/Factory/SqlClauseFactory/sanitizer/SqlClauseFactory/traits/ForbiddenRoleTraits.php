<?php

namespace WebApp\Factory\SqlClauseFactory\sanitizer\SqlClauseFactory\traits;

use WebApp\Modele\DataObject\enum\Role;

trait ForbiddenRoleTraits
{
    /**
     * @param array<string, array<string, mixed>> $whereCriteria
     * @param list<Role> $forbiddenRoles
     * @return array<string, array<string, mixed>>
     */
    protected function applyForbiddenRoles(array $whereCriteria, array $forbiddenRoles): array
    {
        if ($forbiddenRoles === []) {
            return $whereCriteria;
        }

        $forbiddenLower = array_map(
            static fn(Role $r): string => strtolower($r->value),
            $forbiddenRoles,
        );

        foreach (['equals', 'not_equals'] as $operator) {
            if (!isset($whereCriteria[$operator]['role'])) {
                continue;
            }

            $whereCriteria = $this->filterForbiddenRoleValues($whereCriteria, $operator, $forbiddenLower);
        }

        return $whereCriteria;
    }

    /**
     * @param array<string, array<string, mixed>> $whereCriteria
     * @param list<string> $forbiddenLower
     * @return array<string, array<string, mixed>>
     */
    private function filterForbiddenRoleValues(
        array $whereCriteria,
        string $operator,
        array $forbiddenLower,
    ): array {
        $raw = $whereCriteria[$operator]['role'];
        $values = is_array($raw) ? $raw : [$raw];

        $allowed = array_values(array_filter(
            $values,
            static fn(mixed $val): bool => is_scalar($val)
                && !in_array(strtolower(trim((string) $val)), $forbiddenLower, true),
        ));

        if ($allowed === []) {
            unset($whereCriteria[$operator]['role']);
            if ($whereCriteria[$operator] === []) {
                unset($whereCriteria[$operator]);
            }
        } else {
            $whereCriteria[$operator]['role'] = is_array($raw) ? $allowed : $allowed[0];
        }

        return $whereCriteria;
    }
}