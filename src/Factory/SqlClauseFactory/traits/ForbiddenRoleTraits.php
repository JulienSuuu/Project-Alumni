<?php

namespace WebApp\Factory\SqlClauseFactory\traits;

use WebApp\Modele\DataObject\enum\Role;

/**
 * Trait utilitaire fournissant des règles d'assainissement sur les critères `WHERE`
 * liés aux rôles interdits ({@see Role}).
 *
 * Utilisé par les sanitizers de clauses SQL afin de retirer les rôles non autorisés
 * des opérateurs `equals` et `not_equals` sur le champ `role`.
 */
trait ForbiddenRoleTraits
{
    /**
     * Supprime les rôles interdits des filtres `equals` et `not_equals`.
     *
     * Normalise les valeurs interdites en minuscules avant de déléguer le filtrage
     * à {@see filterForbiddenRoleValues()}.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères `WHERE` structurés par opérateur et champ.
     * @param list<Role> $forbiddenRoles Rôles à exclure du filtrage.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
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
     * Filtre les valeurs interdites pour un opérateur donné sur le champ `role`.
     *
     * Supprime l'entrée de champ (et l'opérateur s'il devient vide) lorsque plus aucune
     * valeur autorisée ne subsiste ; préserve la forme scalaire ou tableau d'origine.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères `WHERE` en cours de traitement.
     * @param string $operator Opérateur ciblé (`'equals'` ou `'not_equals'`).
     * @param list<string> $forbiddenLower Liste des valeurs de rôles interdites normalisées en minuscules.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` mis à jour.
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
