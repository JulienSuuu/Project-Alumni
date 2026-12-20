<?php

declare(strict_types=1);

namespace WebApp\Factory;

use WebApp\Attributes\component\Factory;
use WebApp\Attributes\InjectArray;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Factory\SqlClauseFactory\AbstractSqlClauseFactory;
use WebApp\Services\utilisateur\UtilisateurService;

/**
 * Factory chargée de construire et fusionner les clauses `WHERE` SQL
 * selon le rôle de l'utilisateur et les critères fournis par l'appelant.
 *
 * Résout la première implémentation de {@see AbstractSqlClauseFactory} compatible
 * avec le rôle de l'utilisateur courant, assainit les filtres utilisateur,
 * puis combine les contraintes métier avec les critères demandés.
 */
#[Factory]
class WhereClauseFactory
{
    /**
     * @param UtilisateurService $utilisateurService Service utilisé pour charger l'utilisateur cible par identifiant.
     * @param list<AbstractSqlClauseFactory> $factories Factories de clauses SQL injectées automatiquement via {@see InjectArray}.
     */
    public function __construct(
        private UtilisateurService $utilisateurService,
        #[InjectArray(AbstractSqlClauseFactory::class)]
        private array $factories,
    ) {}

    /**
     * Construit les clauses `WHERE` pour la liste des candidatures visible par `$id`.
     *
     * @param string $id Identifiant de l'utilisateur courant.
     * @param array<string, mixed> $whereClause Critères de filtrage bruts fournis par la requête.
     *
     * @return array<string, mixed> Clauses fusionnées (contraintes de rôle + critères assainis).
     *
     * @throws DataNotFoundException Si l'utilisateur correspondant à `$id` est introuvable.
     * @throws ForbiddenException Si la factory de rôle refuse l'accès ou le filtrage.
     */
    public function getClauseCandidatureForUser(string $id, array $whereClause): array
    {
        $user = $this->utilisateurService->getUtilisateurById($id);

        $roleClause = [];
        $sanitizedWhere = $whereClause;

        foreach ($this->factories as $factory) {
            if ($factory->supports($user->getRole())) {
                $sanitizedWhere = $factory->sanitizeCandidatureListWhere($whereClause, $user);
                $roleClause = $factory->getCandidatureClauseForUser($user);
                break;
            }
        }

        return $this->mergeClauses($roleClause, $sanitizedWhere);
    }

    /**
     * Construit les clauses `WHERE` pour la liste des utilisateurs visible par `$id`.
     *
     * Applique les restrictions de rôle, assainit les filtres puis exclut systématiquement
     * l'identifiant de l'utilisateur courant (`not_equals.id`) lorsque celui-ci est non vide.
     *
     * @param string $id Identifiant de l'utilisateur courant.
     * @param array<string, mixed> $whereClause Critères de filtrage bruts fournis par la requête.
     *
     * @return array<string, mixed> Clauses fusionnées incluant l'exclusion de l'utilisateur courant.
     *
     * @throws DataNotFoundException Si l'utilisateur correspondant à `$id` est introuvable.
     * @throws ForbiddenException Si la factory de rôle refuse l'accès ou le filtrage.
     */
    public function getClauseUserListForUser(string $id, array $whereClause): array
    {
        $user = $this->utilisateurService->getUtilisateurById($id);

        $roleClause = [];
        $sanitizedWhere = $whereClause;

        foreach ($this->factories as $factory) {
            if ($factory->supports($user->getRole())) {
                $sanitizedWhere = $factory->sanitizeUserListWhere($whereClause, $user);
                $roleClause = $factory->getUserListClauseForUser($user);
                break;
            }
        }

        $merged = $this->mergeClauses($sanitizedWhere, $roleClause);

        if ($user->getId() !== '') {
            $existingIds = $merged['not_equals']['id'] ?? [];
            $idsArray = is_array($existingIds) ? $existingIds : [$existingIds];
            $merged['not_equals']['id'] = array_values(array_unique([...$idsArray, $user->getId()]));
        }

        return $merged;
    }

    /**
     * Fusionne deux ensembles de clauses SQL structurés par `[opérateur][champ] => valeurs`.
     *
     * Déduplique les valeurs scalaires lorsqu'il n'y a pas de sous-tableaux (ex. bornes `between`),
     * et conserve la structure imbriquée dans le cas contraire.
     *
     * @param array<string, mixed> $userWhere Clauses issues des critères utilisateur.
     * @param array<string, mixed> $roleClause Clauses imposées par le rôle.
     *
     * @return array<string, mixed> Ensemble fusionné de clauses `WHERE`.
     */
    public function mergeClauses(array $userWhere, array $roleClause): array
    {
        $merged = $userWhere;

        foreach ($roleClause as $operator => $fields) {
            if (!is_array($fields)) {
                continue;
            }

            foreach ($fields as $field => $values) {
                $existing = $merged[$operator][$field] ?? [];

                if (is_array($existing) && is_array($values)) {
                    $combined = [...$existing, ...$values];

                    $hasNestedArrays = array_any($combined, static fn ($array): bool => is_array($array));
                    $merged[$operator][$field] = $hasNestedArrays
                        ? $combined
                        : array_values(array_unique($combined));
                } else {
                    $merged[$operator][$field] = $values;
                }
            }
        }

        return $merged;
    }

    /**
     * Construit les clauses `WHERE` pour la liste des événements visible par `$id`.
     *
     * @param string $id Identifiant de l'utilisateur courant.
     * @param array<string, mixed> $whereClause Critères de filtrage bruts fournis par la requête.
     *
     * @return array<string, mixed> Clauses fusionnées (contraintes de rôle + critères assainis).
     *
     * @throws DataNotFoundException Si l'utilisateur correspondant à `$id` est introuvable.
     */
    public function getClauseUserEventList(string $id, array $whereClause): array
    {
        $utilisateur = $this->utilisateurService->getUtilisateurById($id);

        $roleClause = [];
        $sanitizedWhere = $whereClause;

        foreach ($this->factories as $factory) {
            if ($factory->supports($utilisateur->getRole())) {
                $sanitizedWhere = $factory->sanitizeEventListWhere($whereClause, $utilisateur);
                $roleClause = $factory->getEventListClauseForUser($utilisateur);
                break;
            }
        }

        return $this->mergeClauses($roleClause, $sanitizedWhere);
    }
}
