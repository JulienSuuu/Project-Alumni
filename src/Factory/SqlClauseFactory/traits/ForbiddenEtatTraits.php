<?php

namespace WebApp\Factory\SqlClauseFactory\traits;

use WebApp\Modele\DataObject\enum\EtatPublication;

/**
 * Trait utilitaire fournissant des règles d'assainissement sur les critères `WHERE`
 * liés aux états de publication interdits ({@see EtatPublication}).
 *
 * Utilisé par les sanitizers de clauses SQL afin de retirer les valeurs interdites
 * des opérateurs `equals` et `not_equals` sur le champ `etatpublication`.
 */
trait ForbiddenEtatTraits
{
    /**
     * Supprime les états de publication interdits des filtres `equals` et `not_equals`.
     *
     * Normalise les valeurs interdites en minuscules avant de déléguer le filtrage
     * à {@see filterForbiddenEtatPublicationValues()}.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères `WHERE` structurés par opérateur et champ.
     * @param list<EtatPublication> $forbiddenEtats États de publication à exclure du filtrage.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` assainis.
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
     * Filtre les valeurs interdites pour un opérateur donné sur le champ `etatpublication`.
     *
     * Supprime l'entrée de champ (et l'opérateur s'il devient vide) lorsque plus aucune
     * valeur autorisée ne subsiste ; préserve la forme scalaire ou tableau d'origine.
     *
     * @param array<string, array<string, mixed>> $whereCriteria Critères `WHERE` en cours de traitement.
     * @param string $operator Opérateur ciblé (`'equals'` ou `'not_equals'`).
     * @param list<string> $forbiddenLower Liste des valeurs interdites normalisées en minuscules.
     *
     * @return array<string, array<string, mixed>> Critères `WHERE` mis à jour.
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
